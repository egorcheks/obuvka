<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои заказы</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-main text-dark p-8 min-h-screen">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8 border-b-2 border-accent pb-4">
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-dark transition flex items-center gap-2 font-medium">
                <span>←</span> Вернуться в каталог
            </a>
            <a href="{{ route('cart.index') }}" class="bg-accent text-white px-5 py-2.5 rounded-lg font-medium hover:opacity-80 transition shadow-sm">
                Корзина
            </a>
        </div>

        <h1 class="text-4xl font-extrabold mb-8 text-dark">История заказов</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded-xl mb-6">{{ session('success') }}</div>
        @endif

        <div class="bg-white border border-gray-300 rounded-2xl overflow-hidden shadow-sm">
            <table class="w-full text-left">
                <thead class="bg-second border-b border-gray-300 text-gray-700 text-sm uppercase tracking-wider">
                    <tr>
                        <th class="p-5 font-bold">№ Заказа</th>
                        <th class="p-5 font-bold">Дата</th>
                        <th class="p-5 font-bold">Сумма</th>
                        <th class="p-5 font-bold">Статус</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-5 font-black text-dark">#{{ $order->id }}</td>
                            <td class="p-5 text-gray-600">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            <td class="p-5 font-bold text-dark">{{ number_format($order->total, 0, '', ' ') }} ₽</td>
                            <td class="p-5">
                                <span class="px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wide border
                                    @if($order->status == 'new') bg-blue-100 text-blue-800 border-blue-300
                                    @elseif($order->status == 'processing') bg-yellow-100 text-yellow-800 border-yellow-300
                                    @elseif($order->status == 'done') bg-green-100 text-green-800 border-green-300
                                    @else bg-red-100 text-red-800 border-red-300 @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-gray-500 text-lg">
                                У вас пока нет оформленных заказов.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    </div>
</body>
</html>