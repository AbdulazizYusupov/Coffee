<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Addition extends Model
{
    protected $fillable = ['name', 'price'];

    // Bu addition qaysi orderlarda ishlatilgan
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_additions');
    }
}