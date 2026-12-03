<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заказ №{{ $order->id }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-main text-dark p-8 min-h-screen">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6 flex justify-between items-center border-b-2 border-accent pb-4">
            <a href="{{ route('admin.orders.index') }}" class="text-gray-600 hover:text-dark transition flex items-center gap-2 font-medium">
                <span>←</span> Назад к списку заказов
            </a>
            <a href="{{ route('home') }}" class="text-accent hover:underline font-medium">В каталог</a>
        </div>
        
        <div class="bg-white border border-gray-300 p-8 rounded-2xl shadow-sm">
            <div class="flex justify-between items-start mb-8 border-b border-gray-200 pb-6">
                <div>
                    <h1 class="text-3xl font-extrabold mb-2 text-dark">Заказ №{{ $order->id }}</h1>
                    <p class="text-gray-600">Клиент: <span class="text-dark font-bold">{{ $order->customer_name }}</span></p>
                    <p class="text-gray-500 text-sm mt-1">Оформлен: {{ $order->created_at->format('d.m.Y H:i') }}</p>
                </div>
                <span class="px-4 py-2 rounded-xl text-sm font-bold uppercase tracking-wide border
                    @if($order->status == 'new') bg-blue-100 text-blue-800 border-blue-300
                    @elseif($order->status == 'processing') bg-yellow-100 text-yellow-800 border-yellow-300
                    @elseif($order->status == 'done') bg-green-100 text-green-800 border-green-300
                    @else bg-red-100 text-red-800 border-red-300 @endif">
                    {{ $order->status }}
                </span>
            </div>

            <table class="w-full text-left mt-4">
                <thead class="bg-second border-b border-gray-300 text-gray-700 text-sm uppercase">
                    <tr>
                        <th class="p-4 rounded-tl-lg">Товар</th>
                        <th class="p-4">Размер</th>
                        <th class="p-4">Цена</th>
                        <th class="p-4">Кол-во</th>
                        <th class="p-4 rounded-tr-lg">Сумма</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($order->items as $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4">
                                <div class="font-bold text-dark">{{ $item->productSize->product->name }}</div>
                                <div class="text-sm text-gray-500">{{ $item->productSize->product->brand }}</div>
                            </td>
                            <td class="p-4 text-gray-700 font-bold">{{ rtrim(rtrim($item->productSize->size, '0'), '.') }}</td>
                            <td class="p-4 text-gray-600">{{ number_format($item->unit_price, 0, '', ' ') }} ₽</td>
                            <td class="p-4 font-bold text-dark">{{ $item->quantity }} шт.</td>
                            <td class="p-4 font-black text-dark">{{ number_format($item->unit_price * $item->quantity, 0, '', ' ') }} ₽</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-8 pt-6 border-t-2 border-accent text-right">
                <span class="text-gray-600 text-lg mr-4 font-medium">Итого к оплате:</span>
                <span class="text-4xl font-black text-dark">{{ number_format($order->total, 0, '', ' ') }} ₽</span>
            </div>
        </div>
    </div>
</body>
</html>