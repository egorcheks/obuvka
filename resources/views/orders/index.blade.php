<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои заказы</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-950 text-white p-8 min-h-screen">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8 border-b border-zinc-800 pb-4">
            <a href="{{ route('home') }}" class="text-zinc-400 hover:text-white transition flex items-center gap-2">
                <span>←</span> Вернуться в каталог
            </a>
        </div>

        <h1 class="text-4xl font-extrabold mb-8">История заказов</h1>

        @if(session('success'))
            <div class="bg-green-900/50 border border-green-500 text-green-200 p-4 rounded-xl mb-6">{{ session('success') }}</div>
        @endif

        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-zinc-950 border-b border-zinc-800 text-zinc-400 text-sm uppercase tracking-wider">
                    <tr>
                        <th class="p-5 font-semibold">№ Заказа</th>
                        <th class="p-5 font-semibold">Дата</th>
                        <th class="p-5 font-semibold">Сумма</th>
                        <th class="p-5 font-semibold">Статус</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    @forelse($orders as $order)
                        <tr class="hover:bg-zinc-800/50 transition">
                            <td class="p-5 font-bold">{{ $order->id }}</td>
                            <td class="p-5 text-zinc-400">{{ $order->created_at->format('d.m.Y H:i') }}</td>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-zinc-400 text-lg">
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