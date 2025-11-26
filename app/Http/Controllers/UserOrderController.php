<?php
// app/Http/Controllers/UserOrderController.php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserOrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()
            ->with('products')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Проверяем, что заказ принадлежит текущему пользователю
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Доступ запрещен');
        }

        $order->load('products');

        return view('user.orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Доступ запрещен');
        }

        // Можно отменять только заказы в статусе "pending"
        if ($order->status === 'pending') {
            $order->update(['status' => 'cancelled']);
            return redirect()->back()->with('success', 'Заказ успешно отменен');
        }

        return redirect()->back()->with('error', 'Невозможно отменить заказ');
    }
}