<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Drink;
use App\Models\Product;
use App\Models\Addition;
use App\Models\Order;
use App\Models\OrderDrink;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class BaristaController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', true)->withCount('drinks')->get();
        $drinks = Drink::with(['category', 'sizes'])->get()->groupBy('category_id');
        $products = Product::where('status', true)->get();
        $additions = Addition::all();

        return view('barista.index', compact('categories', 'drinks', 'products', 'additions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_type' => 'required|in:cash,card',
            'drinks' => 'nullable|array',
            'drinks.*.drink_id' => 'required_with:drinks|exists:drinks,id',
            'drinks.*.size_id' => 'required_with:drinks|exists:drink_sizes,id',
            'drinks.*.count' => 'required_with:drinks|integer|min:1',
            'drinks.*.additions' => 'nullable|array',
            'drinks.*.additions.*' => 'exists:additions,id',
            'products' => 'nullable|array',
            'products.*.product_id' => 'required_with:products|exists:products,id',
            'products.*.count' => 'required_with:products|integer|min:1',
        ]);

        if (empty($request->drinks) && empty($request->products)) {
            return back()->withErrors(['cart' => 'Korzinka bo\'sh'])->withInput();
        }

        $firstProduct = !empty($request->products) ? $request->products[0] : null;

        $order = Order::create([
            'product_id' => $firstProduct ? $firstProduct['product_id'] : null,
            'product_count' => $firstProduct ? $firstProduct['count'] : null,
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'payment_type' => $request->payment_type,
        ]);

        foreach ($request->drinks ?? [] as $drinkData) {
            $orderDrink = OrderDrink::create([
                'order_id' => $order->id,
                'drink_id' => $drinkData['drink_id'],
                'count' => $drinkData['count'],
            ]);
            if (!empty($drinkData['additions'])) {
                $orderDrink->additions()->attach($drinkData['additions']);
            }
            $drink = Drink::find($drinkData['drink_id']);
            if ($drink) {
                $wh = Warehouse::where('type', $drink->type)->first();
                if ($wh)
                    $wh->update(['count' => max(0, $wh->count - $drinkData['count'])]);
            }
        }

        foreach ($request->products ?? [] as $pData) {
            $prod = Product::find($pData['product_id']);
            if ($prod) {
                $newCount = max(0, $prod->count - $pData['count']);
                $prod->update(['count' => $newCount, 'status' => $newCount > 0]);
            }
        }

        return redirect()->route('barista.index')->with('success', 'Buyurtma qabul qilindi! ✅');
    }
}