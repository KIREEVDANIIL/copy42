<?php
// app/Http/Controllers/CheckoutController.php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }

        $products = [];
        $total = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                // Обрабатываем обе структуры данных
                if (is_array($item)) {
                    // Новая структура: массив с данными
                    $product->quantity = $item['quantity'];
                } else {
                    // Старая структура: просто число
                    $product->quantity = $item;
                }
                $products[] = $product;
                $total += $product->price * $product->quantity;
            }
        }

        return view('checkout', compact('products', 'total'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Создаем заказ
        $order = Order::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'comment' => $request->comment,
            'status' => 'pending',
            'total' => 0,
        ]);

        // Добавляем товары в заказ
        $total = 0;
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                // Обрабатываем обе структуры данных
                if (is_array($item)) {
                    $quantity = $item['quantity'];
                } else {
                    $quantity = $item;
                }

                $order->products()->attach($productId, [
                    'quantity' => $quantity,
                    'price' => $product->price,
                ]);
                $total += $product->price * $quantity;
                
                // Уменьшаем количество на складе
                $product->decrement('stock', $quantity);
            }
        }

        // Обновляем общую сумму заказа
        $order->update(['total' => $total]);

        // Очищаем корзину
        session()->forget('cart');

        return redirect()->route('checkout.success', $order->id);
    }

    public function success(Order $order)
    {
        return view('checkout-success', compact('order'));
    }
}