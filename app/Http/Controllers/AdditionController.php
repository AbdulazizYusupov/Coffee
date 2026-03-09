<?php

namespace App\Http\Controllers;

use App\Models\Addition;
use Illuminate\Http\Request;

class AdditionController extends Controller
{
    public function index()
    {
        $additions = Addition::latest()->paginate(10);
        return view('additions.index', compact('additions'));
    }

    public function create()
    {
        return view('additions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
        ]);

        Addition::create($request->only('name', 'price'));

        return redirect()->route('additions.index')->with('success', 'Qo\'shimcha yaratildi');
    }

    public function show(Addition $addition)
    {
        return view('additions.show', compact('addition'));
    }

    public function edit(Addition $addition)
    {
        return view('additions.edit', compact('addition'));
    }

    public function update(Request $request, Addition $addition)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
        ]);

        $addition->update($request->only('name', 'price'));

        return redirect()->route('additions.index')->with('success', 'Qo\'shimcha yangilandi');
    }

    public function destroy(Addition $addition)
    {
        $addition->delete();
        return redirect()->route('additions.index')->with('success', 'Qo\'shimcha o\'chirildi');
    }
}