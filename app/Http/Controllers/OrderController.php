<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDrink;
use App\Models\Product;
use App\Models\Drink;
use App\Models\Addition;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['product', 'orderDrinks.drink', 'orderDrinks.additions'])
            ->when($request->date, fn($q) => $q->whereDate('date', $request->date))
            ->when($request->payment, fn($q) => $q->where('payment_type', $request->payment))
            ->latest('date')
            ->latest('time')
            ->paginate(15);

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $products = Product::where('status', true)->get();
        $drinks = Drink::all();
        $additions = Addition::all();

        return view('orders.create', compact('products', 'drinks', 'additions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'product_count' => 'nullable|integer|min:1',
            'drinks' => 'nullable|array',
            'drinks.*.drink_id' => 'required_with:drinks|exists:drinks,id',
            'drinks.*.count' => 'required_with:drinks|integer|min:1',
            'drinks.*.additions' => 'nullable|array',
            'drinks.*.additions.*' => 'exists:additions,id',
        ]);

        if (!$request->product_id && empty($request->drinks)) {
            return back()
                ->withErrors(['drinks' => 'Kamida bitta ichimlik yoki mahsulot tanlang'])
                ->withInput();
        }

        $order = Order::create([
            'product_id' => $request->product_id,
            'product_count' => $request->product_id ? ($request->product_count ?? 1) : null,
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
        ]);

        // Har ichimlik alohida saqlash
        foreach ($request->drinks ?? [] as $drinkData) {
            $orderDrink = OrderDrink::create([
                'order_id' => $order->id,
                'drink_id' => $drinkData['drink_id'],
                'count' => $drinkData['count'],
            ]);
            if (!empty($drinkData['additions'])) {
                $orderDrink->additions()->attach($drinkData['additions']);
            }

            // Ombordan stakan minus qilish (drink.type ga qarab)
            $drink = \App\Models\Drink::find($drinkData['drink_id']);
            if ($drink) {
                $warehouse = \App\Models\Warehouse::where('type', $drink->type)->first();
                if ($warehouse) {
                    $newCount = max(0, $warehouse->count - $drinkData['count']);
                    $warehouse->update(['count' => $newCount]);
                }
            }
        }

        // Product count kamaytirish
        if ($request->product_id) {
            $product = Product::find($request->product_id);
            $newCount = max(0, $product->count - ($request->product_count ?? 1));
            $product->update(['count' => $newCount, 'status' => $newCount > 0]);
        }

        return redirect()->route('orders.index')->with('success', 'Buyurtma muvaffaqiyatli qabul qilindi');
    }

    public function show(Order $order)
    {
        $order->load(['product', 'orderDrinks.drink', 'orderDrinks.additions']);
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $products = Product::where('status', true)->orWhere('id', $order->product_id)->get();
        $drinks = Drink::all();
        $additions = Addition::all();
        $order->load(['product', 'orderDrinks.drink', 'orderDrinks.additions']);

        return view('orders.edit', compact('order', 'products', 'drinks', 'additions'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'product_count' => 'nullable|integer|min:1',
            'drinks' => 'nullable|array',
            'drinks.*.drink_id' => 'required_with:drinks|exists:drinks,id',
            'drinks.*.count' => 'required_with:drinks|integer|min:1',
            'drinks.*.additions' => 'nullable|array',
            'drinks.*.additions.*' => 'exists:additions,id',
        ]);

        if (!$request->product_id && empty($request->drinks)) {
            return back()
                ->withErrors(['drinks' => 'Kamida bitta ichimlik yoki mahsulot tanlang'])
                ->withInput();
        }

        // Eski product count qaytarish
        if ($order->product_id) {
            $old = Product::find($order->product_id);
            $restored = $old->count + ($order->product_count ?? 0);
            $old->update(['count' => $restored, 'status' => $restored > 0]);
        }

        $order->update([
            'product_id' => $request->product_id,
            'product_count' => $request->product_id ? ($request->product_count ?? 1) : null,
        ]);

        // Eski orderDrinks o'chirib yangilarini saqlash
        foreach ($order->orderDrinks as $od) {
            $od->additions()->detach();
            // Eski stakanni omborga qaytarish
            $oldDrink = \App\Models\Drink::find($od->drink_id);
            if ($oldDrink) {
                $wh = \App\Models\Warehouse::where('type', $oldDrink->type)->first();
                if ($wh)
                    $wh->increment('count', $od->count);
            }
        }
        $order->orderDrinks()->delete();

        foreach ($request->drinks ?? [] as $drinkData) {
            $orderDrink = OrderDrink::create([
                'order_id' => $order->id,
                'drink_id' => $drinkData['drink_id'],
                'count' => $drinkData['count'],
            ]);
            if (!empty($drinkData['additions'])) {
                $orderDrink->additions()->attach($drinkData['additions']);
            }
            // Ombordan stakan minus qilish
            $drink = \App\Models\Drink::find($drinkData['drink_id']);
            if ($drink) {
                $wh = \App\Models\Warehouse::where('type', $drink->type)->first();
                if ($wh) {
                    $wh->update(['count' => max(0, $wh->count - $drinkData['count'])]);
                }
            }
        }

        // Yangi product count kamaytirish
        if ($request->product_id) {
            $prod = Product::find($request->product_id);
            $newCount = max(0, $prod->count - ($request->product_count ?? 1));
            $prod->update(['count' => $newCount, 'status' => $newCount > 0]);
        }

        return redirect()->route('orders.index')->with('success', 'Buyurtma muvaffaqiyatli yangilandi');
    }

    public function destroy(Order $order)
    {
        if ($order->product_id) {
            $product = Product::find($order->product_id);
            $restoredCount = $product->count + ($order->product_count ?? 0);
            $product->update(['count' => $restoredCount, 'status' => $restoredCount > 0]);
        }

        foreach ($order->orderDrinks as $od) {
            $od->additions()->detach();
            // Stakanni omborga qaytarish
            $drink = \App\Models\Drink::find($od->drink_id);
            if ($drink) {
                $wh = \App\Models\Warehouse::where('type', $drink->type)->first();
                if ($wh)
                    $wh->increment('count', $od->count);
            }
        }
        $order->orderDrinks()->delete();
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Buyurtma o\'chirildi');
    }
}