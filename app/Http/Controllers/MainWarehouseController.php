<?php

namespace App\Http\Controllers;

use App\Models\MainWarehouse;
use App\Models\Warehouse;
use App\Models\WarehouseTransfer;
use Illuminate\Http\Request;

class MainWarehouseController extends Controller
{
    public function index()
    {
        $items = MainWarehouse::latest()->paginate(20);
        return view('warehouses.main.index', compact('items'));
    }

    public function create()
    {
        return view('warehouses.main.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|integer|min:1',
            'size' => 'nullable|numeric|min:0',
            'unit' => 'required|string|max:50',
            'type' => 'nullable|string|max:100',
        ]);

        MainWarehouse::create($request->only('name', 'amount', 'size', 'unit', 'type'));

        return redirect()->route('main-warehouse.index')
            ->with('success', 'Mahsulot katta omborga qo\'shildi');
    }

    public function edit(MainWarehouse $mainWarehouse)
    {
        return view('warehouses.main.edit', compact('mainWarehouse'));
    }

    public function update(Request $request, MainWarehouse $mainWarehouse)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|integer|min:0',
            'size' => 'nullable|numeric|min:0',
            'unit' => 'required|string|max:50',
            'type' => 'nullable|string|max:100',
        ]);

        $mainWarehouse->update($request->only('name', 'amount', 'size', 'unit', 'type'));

        return redirect()->route('main-warehouse.index')
            ->with('success', 'Mahsulot yangilandi');
    }

    public function destroy(MainWarehouse $mainWarehouse)
    {
        $mainWarehouse->delete();
        return redirect()->route('main-warehouse.index')
            ->with('success', 'Mahsulot o\'chirildi');
    }

    public function transferForm(MainWarehouse $mainWarehouse)
    {
        return view('warehouses.main.transfer', compact('mainWarehouse'));
    }

    public function transfer(Request $request, MainWarehouse $mainWarehouse)
    {
        $request->validate([
            'amount' => 'required|integer|min:1|max:' . $mainWarehouse->amount,
        ]);

        // Warehouse da xuddi shu narsa bormi (name + size + unit + type)?
        $warehouse = Warehouse::where('name', $mainWarehouse->name)
            ->where('size', $mainWarehouse->size)
            ->where('unit', $mainWarehouse->unit)
            ->where('type', $mainWarehouse->type)
            ->first();

        if ($warehouse) {
            $warehouse->increment('amount', $request->amount);
        } else {
            $warehouse = Warehouse::create([
                'name' => $mainWarehouse->name,
                'size' => $mainWarehouse->size,
                'unit' => $mainWarehouse->unit,
                'type' => $mainWarehouse->type,
                'amount' => $request->amount,
            ]);
        }

        $mainWarehouse->decrement('amount', $request->amount);

        WarehouseTransfer::create([
            'main_warehouse_id' => $mainWarehouse->id,
            'warehouse_id' => $warehouse->id,
            'amount' => $request->amount,
        ]);

        return redirect()->route('main-warehouse.index')
            ->with('success', $request->amount . ' ' . $mainWarehouse->unit . ' ' . $mainWarehouse->name . ' kafe omboriga o\'tkazildi');
    }
}