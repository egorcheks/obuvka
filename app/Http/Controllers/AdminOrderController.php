<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    private function checkAccess()
    {
        if (!in_array(auth()->user()->role, ['admin', 'manager'])) {
            abort(403, 'Доступ запрещен. Только для менеджеров и администраторов.');
        }
    }

    public function index()
    {
        $this->checkAccess();
        $orders = Order::latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->checkAccess();
        $order->load('items.productSize.product');
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $this->checkAccess();
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Только администратор может редактировать заказы.');
        }
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $this->checkAccess();
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:new,processing,done,canceled',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Статус заказа обновлен!');
    }

    public function destroy(Order $order)
    {
        $this->checkAccess();
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Заказ удален!');
    }
}