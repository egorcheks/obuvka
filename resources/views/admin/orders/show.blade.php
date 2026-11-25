<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заказ №{{ $order->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        dark: '#09090b',
                        card: '#18181b',
                        border: '#27272a',
                        muted: '#a1a1aa'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-dark text-white p-8">
    <div class="max-w-4xl mx-auto">
        <a href="{{ route('admin.orders.index') }}" class="text-muted hover:text-white transition flex items-center gap-2 mb-6">
            <span>←</span> Назад к списку заказов
        </a>
        
        <div class="bg-card border border-border p-8 rounded-2xl">
            <div class="flex justify-between items-start mb-6 border-b border-border pb-6">
                <div>
                    <h1 class="text-3xl font-extrabold mb-2">Заказ №{{ $order->id }}</h1>
                    <p class="text-muted">Клиент: <span class="text-white font-semibold">{{ $order->customer_name }}</span></p>
                    <p class="text-muted text-sm mt-1">Оформлен: {{ $order->created_at->format('d.m.Y H:i') }}</p>
                </div>
                <span class="px-4 py-2 rounded-xl text-sm font-bold uppercase tracking-wide border
                    @if($order->status == 'new') bg-blue-900/30 text-blue-300 border-blue-800
                    @elseif($order->status == 'processing') bg-yellow-900/30 text-yellow-300 border-yellow-800
                    @elseif($order->status == 'done') bg-green-900/30 text-green-300 border-green-800
                    @else bg-red-900/30 text-red-300 border-red-800 @endif">
                    {{ $order->status }}
                </span>
            </div>

            <table class="w-full text-left mt-4">
                <thead class="bg-dark border-b border-border text-muted text-sm uppercase">
                    <tr>
                        <th class="p-4 rounded-tl-lg">Товар</th>
                        <th class="p-4">Размер</th>
                        <th class="p-4">Цена</th>
                        <th class="p-4">Кол-во</th>
                        <th class="p-4 rounded-tr-lg">Сумма</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach($order->items as $item)
                        <tr class="hover:bg-gray-800/30 transition">
                            <td class="p-4">
                                <div class="font-bold">{{ $item->productSize->product->name }}</div>
                                <div class="text-sm text-muted">{{ $item->productSize->product->brand }}</div>
                            </td>
                            <td class="p-4 text-muted">{{ rtrim(rtrim($item->productSize->size, '0'), '.') }}</td>
                            <td class="p-4 text-muted">{{ number_format($item->unit_price, 0, '', ' ') }} ₽</td>
                            <td class="p-4 font-bold">{{ $item->quantity }} шт.</td>
                            <td class="p-4 font-bold">{{ number_format($item->unit_price * $item->quantity, 0, '', ' ') }} ₽</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-8 pt-6 border-t border-border text-right">
                <span class="text-muted text-lg mr-4">Итого к оплате:</span>
                <span class="text-4xl font-black">{{ number_format($order->total, 0, '', ' ') }} ₽</span>
            </div>
        </div>
    </div>
</body>
</html>