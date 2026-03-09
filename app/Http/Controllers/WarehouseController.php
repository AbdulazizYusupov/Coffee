<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use App\Models\WarehouseTransfer;

class WarehouseController extends Controller
{
    public function index()
    {
        $items = Warehouse::latest()->paginate(20);
        $transfers = WarehouseTransfer::with(['mainWarehouse'])
            ->latest()
            ->take(10)
            ->get();

        return view('warehouses.index', compact('items', 'transfers'));
    }
}