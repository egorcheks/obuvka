<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<style>
    body {
        background-color: #09090b !important;
        color: white !important;
    }
</style>
<body class="bg-zinc-950 text-white p-8 min-h-screen">
    <div class="max-w-5xl mx-auto">
        <a href="{{ route('home') }}" class="text-zinc-400 hover:text-white transition flex items-center gap-2 mb-6">
            <span>←</span> Вернуться в каталог
        </a>
        <h1 class="text-4xl font-extrabold text-white mb-8">Ваша корзина</h1>

        @if(session('success'))
            <div class="bg-green-900/50 border border-green-500 text-green-200 p-4 rounded-xl mb-6">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-900/50 border border-red-500 text-red-200 p-4 rounded-xl mb-6">{{ session('error') }}</div>
        @endif

        @if(empty($cart))
            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-12 text-center">
                <p class="text-zinc-400 text-xl mb-4">Ваша корзина пока пуста</p>
                <a href="{{ route('home') }}" class="bg-white text-black inline-block px-6 py-3 rounded-lg font-semibold hover:bg-gray-200 transition">Перейти в каталог</a>
            </div>
        @else
            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-zinc-950 border-b border-zinc-800 text-zinc-400 text-sm uppercase tracking-wider">
                        <tr>
                            <th class="p-5 font-semibold">Товар</th>
                            <th class="p-5 font-semibold">Размер</th>
                            <th class="p-5 font-semibold">Цена</th>
                            <th class="p-5 font-semibold">Кол-во</th>
                            <th class="p-5 font-semibold">Сумма</th>
                            <th class="p-5"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800">
                        @foreach($cart as $id => $item)
                            <tr class="hover:bg-zinc-800/50 transition text-white">
                                <td class="p-5">
                                    <div class="flex items-center gap-5">
                                        <div class="w-16 h-16 bg-zinc-950 rounded-lg flex items-center justify-center p-2">
                                            <img src="{{ asset('storage/products/' . $item['image']) }}" class="w-full h-full object-contain">
                                        </div>
                                        <div>
                                            <div class="font-bold text-white text-lg">{{ $item['name'] }}</div>
                                            <div class="text-sm text-zinc-400">{{ $item['brand'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-5 text-zinc-400 font-medium">{{ rtrim(rtrim($item['size'], '0'), '.') }}</td>
                                <td class="p-5 text-zinc-400">{{ number_format($item['price'], 0, '', ' ') }} ₽</td>
                                <td class="p-5 text-white font-bold">{{ $item['quantity'] }} шт.</td>
                                <td class="p-5 font-bold text-white">{{ number_format($item['price'] * $item['quantity'], 0, '', ' ') }} ₽</td>
                                <td class="p-5 text-right">
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-zinc-400 hover:text-red-400 transition">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-8 flex justify-between items-center bg-zinc-900 border border-zinc-800 p-8 rounded-2xl">
                <div>
                    <p class="text-zinc-400 text-sm mb-1">Итого к оплате:</p>
                    <div class="text-4xl font-black text-white">{{ number_format($total, 0, '', ' ') }} ₽</div>
                </div>
                <form action="{{ route('cart.checkout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-white text-black px-10 py-4 rounded-xl text-lg font-bold hover:bg-gray-200 transition shadow-lg">Оформить заказ</button>
                </form>
            </div>
        @endif
    </div>
</body>
</html>