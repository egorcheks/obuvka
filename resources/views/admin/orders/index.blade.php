<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление заказами</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-main text-dark p-8 min-h-screen">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8 border-b-2 border-accent pb-6">
            <h1 class="text-3xl font-extrabold tracking-tight">Управление заказами</h1>
            <a href="{{ route('home') }}" class="bg-second text-dark border border-accent px-5 py-2.5 rounded-lg font-medium hover:bg-gray-200 transition">
                ← В каталог
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded-xl mb-6">{{ session('success') }}</div>
        @endif

        <div class="bg-white border border-gray-300 rounded-2xl overflow-hidden shadow-sm">
            <table class="w-full text-left">
                <thead class="bg-second border-b border-gray-300 text-gray-700 text-sm uppercase tracking-wider">
                    <tr>
                        <th class="p-5 font-bold">№</th>
                        <th class="p-5 font-bold">Дата</th>
                        <th class="p-5 font-bold">Клиент</th>
                        <th class="p-5 font-bold">Сумма</th>
                        <th class="p-5 font-bold">Статус</th>
                        <th class="p-5 font-bold text-right">Действия</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-5 font-black text-dark">#{{ $order->id }}</td>
                            <td class="p-5 text-gray-600">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            <td class="p-5 text-dark font-medium">{{ $order->customer_name }}</td>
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
                            <td class="p-5 flex justify-end gap-4">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-accent hover:opacity-70 transition font-semibold">Состав</a>
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.orders.edit', $order) }}" class="text-yellow-600 hover:opacity-70 transition font-semibold">Изменить</a>
                                @endif
                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Удалить заказ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:opacity-70 transition font-semibold">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-10 text-center text-gray-500 text-lg">Заказов пока нет.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-8">{{ $orders->links() }}</div>
    </div>
</body>
</html>