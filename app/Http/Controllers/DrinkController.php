<?php

namespace App\Http\Controllers;

use App\Models\Drink;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DrinkController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('status', true)->get();

        $drinks = Drink::with('category')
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
            'size' => 'required|numeric|min:0',
            'price' => 'required|integer|min:0',
            'photo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'type', 'category_id', 'size', 'price');

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('drinks', 'public');
        }

        Drink::create($data);

        return redirect()->route('drinks.index')->with('success', 'Ichimlik qo\'shildi');
    }

    public function edit(Drink $drink)
    {
        $categories = Category::where('status', true)->get();
        return view('drinks.edit', compact('drink', 'categories'));
    }

    public function update(Request $request, Drink $drink)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:kofe,choy,moxito,boshqa',
            'category_id' => 'nullable|exists:categories,id',
            'size' => 'required|numeric|min:0',
            'price' => 'required|integer|min:0',
            'photo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'type', 'category_id', 'size', 'price');

        if ($request->hasFile('photo')) {
            if ($drink->photo)
                Storage::disk('public')->delete($drink->photo);
            $data['photo'] = $request->file('photo')->store('drinks', 'public');
        } elseif ($request->remove_photo && $drink->photo) {
            Storage::disk('public')->delete($drink->photo);
            $data['photo'] = null;
        }

        $drink->update($data);

        return redirect()->route('drinks.index')->with('success', 'Ichimlik yangilandi');
    }

    public function destroy(Drink $drink)
    {
        if ($drink->photo)
            Storage::disk('public')->delete($drink->photo);
        $drink->delete();
        return redirect()->route('drinks.index')->with('success', 'Ichimlik o\'chirildi');
    }
}