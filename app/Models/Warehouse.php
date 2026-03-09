<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable = ['name', 'amount', 'size', 'unit', 'type'];

    public function transfers()
    {
        return $this->hasMany(WarehouseTransfer::class, 'warehouse_id');
    }
}