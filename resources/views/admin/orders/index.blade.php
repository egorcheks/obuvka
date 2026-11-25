<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление заказами</title>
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
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8 border-b border-border pb-6">
            <h1 class="text-3xl font-extrabold tracking-tight">Управление заказами</h1>
            <a href="{{ route('home') }}" class="bg-white text-black px-5 py-2.5 rounded-lg font-medium hover:bg-gray-200 transition">← В каталог</a>
        </div>

        @if(session('success'))
            <div class="bg-green-900/50 border border-green-500 text-green-200 p-4 rounded-xl mb-6">{{ session('success') }}</div>
        @endif

        <div class="bg-card border border-border rounded-2xl overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-dark border-b border-border text-muted text-sm uppercase tracking-wider">
                    <tr>
                        <th class="p-5 font-semibold">№</th>
                        <th class="p-5 font-semibold">Дата</th>
                        <th class="p-5 font-semibold">Клиент</th>
                        <th class="p-5 font-semibold">Сумма</th>
                        <th class="p-5 font-semibold">Статус</th>
                        <th class="p-5 font-semibold text-right">Действия</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-800/50 transition">
                            <td class="p-5 font-bold">{{ $order->id }}</td>
                            <td class="p-5 text-muted">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            <td class="p-5">{{ $order->customer_name }}</td>
                            <td class="p-5 font-bold">{{ number_format($order->total, 0, '', ' ') }} ₽</td>
                            <td class="p-5">
                                <span class="px-3 py-1 rounded-lg text-xs font-semibold uppercase tracking-wide border
                                    @if($order->status == 'new') bg-blue-900/30 text-blue-300 border-blue-800
                                    @elseif($order->status == 'processing') bg-yellow-900/30 text-yellow-300 border-yellow-800
                                    @elseif($order->status == 'done') bg-green-900/30 text-green-300 border-green-800
                                    @else bg-red-900/30 text-red-300 border-red-800 @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="p-5 flex justify-end gap-4">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-400 hover:text-blue-300 transition">Состав</a>
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.orders.edit', $order) }}" class="text-yellow-400 hover:text-yellow-300 transition">Изменить</a>
                                @endif
                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Удалить заказ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-10 text-center text-muted text-lg">Заказов пока нет.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-8">{{ $orders->links() }}</div>
    </div>
</body>
</html>