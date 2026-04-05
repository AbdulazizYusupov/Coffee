<?php

namespace App\Http\Controllers;

use App\Models\Drink;
use App\Models\DrinkSize;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class DrinkController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('status', true)->get();

        $drinks = Drink::with(['category', 'sizes'])
            ->when($request->category, fn($q) => $q->where('category_id', $request->category))
            ->latest()
            ->paginate(12);

        return view('drinks.index', compact('drinks', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('status', true)->get();
        return view('drinks.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:kofe,choy,moxito,boshqa',
            'category_id' => 'nullable|exists:categories,id',
            'photo' => 'nullable|image|max:2048',
            'sizes' => 'required|array|min:1',
            'sizes.*.label' => 'required|in:S,M,L',
            'sizes.*.price' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $data = $request->only('name', 'type', 'category_id');

            if ($request->hasFile('photo')) {
                $data['photo'] = $request->file('photo')->store('drinks', 'public');
            }

            $drink = Drink::create($data);

            $mlMap = ['S' => 200, 'M' => 300, 'L' => 400];
            foreach ($request->sizes as $size) {
                if (!empty($size['label']) && isset($size['price'])) {
                    $drink->sizes()->create([
                        'label' => $size['label'],
                        'ml' => $mlMap[$size['label']],
                        'price' => $size['price'],
                    ]);
                }
            }
        });

        return redirect()->route('drinks.index')->with('success', 'Ichimlik qo\'shildi');
    }

    public function edit(Drink $drink)
    {
        $categories = Category::where('status', true)->get();
        $drink->load('sizes');
        return view('drinks.edit', compact('drink', 'categories'));
    }

    public function update(Request $request, Drink $drink)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:kofe,choy,moxito,boshqa',
            'category_id' => 'nullable|exists:categories,id',
            'photo' => 'nullable|image|max:2048',
            'sizes' => 'required|array|min:1',
            'sizes.*.label' => 'required|in:S,M,L',
            'sizes.*.price' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $drink) {
            $data = $request->only('name', 'type', 'category_id');

            if ($request->hasFile('photo')) {
                if ($drink->photo)
                    Storage::disk('public')->delete($drink->photo);
                $data['photo'] = $request->file('photo')->store('drinks', 'public');
            } elseif ($request->remove_photo && $drink->photo) {
                Storage::disk('public')->delete($drink->photo);
                $data['photo'] = null;
            }

            $drink->update($data);

            // Eski sizelarni o'chir, yangisini yoz
            $drink->sizes()->delete();
            $mlMap = ['S' => 200, 'M' => 300, 'L' => 400];
            foreach ($request->sizes as $size) {
                if (!empty($size['label']) && isset($size['price'])) {
                    $drink->sizes()->create([
                        'label' => $size['label'],
                        'ml' => $mlMap[$size['label']],
                        'price' => $size['price'],
                    ]);
                }
            }
        });

        return redirect()->route('drinks.index')->with('success', 'Ichimlik yangilandi');
    }

    public function destroy(Drink $drink)
    {
        if ($drink->photo)
            Storage::disk('public')->delete($drink->photo);
        $drink->delete(); // cascadeOnDelete sizes ni ham o'chiradi
        return redirect()->route('drinks.index')->with('success', 'Ichimlik o\'chirildi');
    }
}