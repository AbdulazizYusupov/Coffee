<?php
// ============ App\Models\Order.php ============
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'product_id',
        'product_count',
        'date',
        'time',
        'payment_type'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Buyurtmadagi barcha ichimliklar
    public function orderDrinks()
    {
        return $this->hasMany(OrderDrink::class);
    }
}