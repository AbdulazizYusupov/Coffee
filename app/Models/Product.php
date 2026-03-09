<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'count',
        'start_price',
        'percent',
        'sell_price',
        'status',
        'made_date',
        'save_time',
        'photo'
    ];

    protected function casts(): array
    {
        return [
            'made_date' => 'date',
            'status' => 'boolean',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}