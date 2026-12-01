<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductSize;
use Illuminate\Http\Request;

class CartController extends Controller
{
        public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'total')); 
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_size_id' => 'required|exists:product_sizes,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $productSize = ProductSize::with('product')->findOrFail($request->product_size_id);

        if ($request->quantity > $productSize->quantity) {
            return back()->with('error', 'Недостаточно товара на складе!');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$productSize->id])) {
            $newQty = $cart[$productSize->id]['quantity'] + $request->quantity;
            if ($newQty > $productSize->quantity) {
                return back()->with('error', 'Нельзя добавить больше, чем есть на складе!');
            }
            $cart[$productSize->id]['quantity'] = $newQty;
        } else {

            $cart[$productSize->id] = [
                'id' => $productSize->id,
                'name' => $productSize->product->name,
                'brand' => $productSize->product->brand,
                'size' => $productSize->size,
                'price' => $productSize->product->price,
                'quantity' => $request->quantity,
                'image' => $productSize->product->image,
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Товар добавлен в корзину!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return back()->with('success', 'Товар удален из корзины');
    }

    public function checkout(Request $request)
    {
        
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return back()->with('error', 'Корзина пуста!');
        }

        $user = $request->user();

        $order = Order::create([
            'user_id' => $user->id,
            'customer_name' => trim($user->last_name . ' ' . $user->name . ' ' . $user->middle_name),
            'status' => 'new',
            'total' => 0,
        ]);

        foreach ($cart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_size_id' => $id,
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
            ]);


            $productSize = ProductSize::find($id);
            if ($productSize) {
                $productSize->decrement('quantity', $item['quantity']);
            }
        }

        $order->recalcTotal();
        session()->forget('cart');

        return redirect()->route('orders.index')->with('success', 'Заказ №' . $order->id . ' успешно оформлен!');
    }
}