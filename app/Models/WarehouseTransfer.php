<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarehouseTransfer extends Model
{
    protected $fillable = ['main_warehouse_id', 'warehouse_id', 'amount'];

    public function mainWarehouse()
    {
        return $this->belongsTo(MainWarehouse::class, 'main_warehouse_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }
}