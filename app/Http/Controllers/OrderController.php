<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // Показываем только заказы текущего пользователя (по ФИО)
        $userFio = trim($request->user()->last_name . ' ' . $request->user()->name . ' ' . $request->user()->middle_name);
        
        $orders = Order::where('customer_name', $userFio)->latest()->paginate(10);
        
        return view('orders.index', compact('orders'));
    }
}