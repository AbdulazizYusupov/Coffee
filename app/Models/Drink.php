<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Drink extends Model
{
    protected $fillable = ['name', 'type', 'photo', 'category_id', 'description'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function sizes()
    {
        return $this->hasMany(DrinkSize::class)->orderByRaw("FIELD(label,'S','M','L')");
    }

    // Eng arzon narx (index da ko'rsatish uchun)
    public function getMinPriceAttribute()
    {
        return $this->sizes->min('price');
    }
}