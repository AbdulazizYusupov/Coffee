<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(10);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'count' => 'required|integer|min:0',
            'start_price' => 'required|integer|min:0',
            'percent' => 'nullable|numeric|min:0|max:100',
            'sell_price' => 'nullable|integer|min:0',
            'made_date' => 'required|date',
            'save_time' => 'required|integer|min:1',
            'photo' => 'nullable|image|max:2048',
        ]);

        $start_price = (int) $request->start_price;
        $percent = $request->filled('percent') ? (float) $request->percent : null;
        $sell_price = $request->filled('sell_price') ? (int) $request->sell_price : null;

        if ($percent !== null && $sell_price === null) {
            $sell_price = (int) round($start_price + ($start_price * $percent / 100));
        } elseif ($sell_price !== null && $percent === null) {
            $percent = $start_price > 0
                ? round((($sell_price - $start_price) / $start_price) * 100, 2)
                : 0;
        }

        $data = [
            'name' => $request->name,
            'count' => $request->count,
            'start_price' => $start_price,
            'percent' => $percent ?? 0,
            'sell_price' => $sell_price ?? $start_price,
            'status' => $request->count > 0,
            'made_date' => $request->made_date,
            'save_time' => $request->save_time,
        ];

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Mahsulot muvaffaqiyatli yaratildi');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'count' => 'required|integer|min:0',
            'start_price' => 'required|integer|min:0',
            'percent' => 'nullable|numeric|min:0|max:100',
            'sell_price' => 'nullable|integer|min:0',
            'made_date' => 'required|date',
            'save_time' => 'required|integer|min:1',
            'photo' => 'nullable|image|max:2048',
        ]);

        $start_price = (int) $request->start_price;
        $percent = $request->filled('percent') ? (float) $request->percent : null;
        $sell_price = $request->filled('sell_price') ? (int) $request->sell_price : null;

        if ($percent !== null && $sell_price === null) {
            $sell_price = (int) round($start_price + ($start_price * $percent / 100));
        } elseif ($sell_price !== null && $percent === null) {
            $percent = $start_price > 0
                ? round((($sell_price - $start_price) / $start_price) * 100, 2)
                : 0;
        }

        $data = [
            'name' => $request->name,
            'count' => $request->count,
            'start_price' => $start_price,
            'percent' => $percent ?? $product->percent,
            'sell_price' => $sell_price ?? $product->sell_price,
            'status' => $request->count > 0,
            'made_date' => $request->made_date,
            'save_time' => $request->save_time,
        ];

        if ($request->hasFile('photo')) {
            if ($product->photo)
                Storage::disk('public')->delete($product->photo);
            $data['photo'] = $request->file('photo')->store('products', 'public');
        } elseif ($request->remove_photo && $product->photo) {
            Storage::disk('public')->delete($product->photo);
            $data['photo'] = null;
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Mahsulot muvaffaqiyatli yangilandi');
    }

    public function destroy(Product $product)
    {
        if ($product->photo)
            Storage::disk('public')->delete($product->photo);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Mahsulot o\'chirildi');
    }

    public function restock(Request $request, Product $product)
    {
        $request->validate([
            'add_count' => 'required|integer|min:1',
            'made_date' => 'required|date',
        ]);

        $newCount = $product->count + $request->add_count;

        $product->update([
            'count' => $newCount,
            'made_date' => $request->made_date,
            'status' => $newCount > 0,
        ]);

        return redirect()->route('products.index')->with('success', $product->name . ' ga ' . $request->add_count . ' dona qo\'shildi');
    }
}