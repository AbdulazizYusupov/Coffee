<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MainWarehouse extends Model
{
    protected $fillable = ['name', 'amount', 'size', 'unit', 'type'];

    public function transfers()
    {
        return $this->hasMany(WarehouseTransfer::class, 'main_warehouse_id');
    }
}