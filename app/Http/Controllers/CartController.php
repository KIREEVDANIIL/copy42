<?php
// app/Http/Controllers/CartController.php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $products = [];
        $total = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                // Обрабатываем обе структуры данных
                if (is_array($item)) {
                    $product->quantity = $item['quantity'];
                } else {
                    $product->quantity = $item;
                }
                $products[] = $product;
                $total += $product->price * $product->quantity;
            }
        }

        return view('basket', compact('products', 'total'));
    }

    public function add(Product $product)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$product->id])) {
            if (is_array($cart[$product->id])) {
                $cart[$product->id]['quantity']++;
            } else {
                $cart[$product->id]++;
            }
        } else {
            // Создаем новую структуру
            $cart[$product->id] = [
                'quantity' => 1,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image
            ];
        }

        Session::put('cart', $cart);

        return redirect()->back()->with('success', 'Товар добавлен в корзину!');
    }

    public function remove(Product $product)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            Session::put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Товар удален из корзины!');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = Session::get('cart', []);
        
        if (isset($cart[$product->id])) {
            if (is_array($cart[$product->id])) {
                $cart[$product->id]['quantity'] = $request->quantity;
            } else {
                $cart[$product->id] = $request->quantity;
            }
            Session::put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Количество обновлено!');
    }

    public function clear()
    {
        Session::forget('cart');
        return redirect()->back()->with('success', 'Корзина очищена!');
    }

    // Метод для миграции старой структуры в новую
    public function migrate()
    {
        $cart = Session::get('cart', []);
        $newCart = [];

        foreach ($cart as $productId => $item) {
            if (!is_array($item)) {
                // Мигрируем старую структуру в новую
                $product = Product::find($productId);
                if ($product) {
                    $newCart[$productId] = [
                        'quantity' => $item,
                        'name' => $product->name,
                        'price' => $product->price,
                        'image' => $product->image
                    ];
                }
            } else {
                // Уже новая структура
                $newCart[$productId] = $item;
            }
        }

        Session::put('cart', $newCart);
        return redirect()->route('cart.index')->with('success', 'Корзина обновлена!');
    }
}