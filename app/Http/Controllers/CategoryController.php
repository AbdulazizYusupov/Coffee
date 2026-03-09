<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(15);
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'status' => 'boolean',
        ]);

        Category::create([
            'name' => $request->name,
            'status' => $request->boolean('status', true),
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategoriya qo\'shildi');
    }

    public function show(Category $category)
    {
        $drinks = $category->drinks()->latest()->get();
        return view('categories.show', compact('category', 'drinks'));
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'status' => 'boolean',
        ]);

        $category->update([
            'name' => $request->name,
            'status' => $request->boolean('status', true),
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategoriya yangilandi');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Kategoriya o\'chirildi');
    }
}