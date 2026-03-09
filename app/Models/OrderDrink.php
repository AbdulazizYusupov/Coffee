<?php
// ============ App\Models\OrderDrink.php ============
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDrink extends Model
{
    protected $fillable = ['order_id', 'drink_id', 'count'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function drink()
    {
        return $this->belongsTo(Drink::class);
    }

    public function additions()
    {
        return $this->belongsToMany(Addition::class, 'order_drink_additions', 'order_drink_id', 'addition_id');
    }
}