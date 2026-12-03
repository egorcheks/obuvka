<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-main text-dark p-8 min-h-screen">
    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-8 border-b-2 border-accent pb-4">
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-dark transition flex items-center gap-2 font-medium">
                <span>←</span> Вернуться в каталог
            </a>
            @auth
                <a href="{{ route('orders.index') }}" class="bg-second text-dark border border-accent px-5 py-2.5 rounded-lg font-medium hover:bg-gray-200 transition">
                    Мои заказы
                </a>
            @endauth
        </div>

        <h1 class="text-4xl font-extrabold mb-8 text-dark">Ваша корзина</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded-xl mb-6">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded-xl mb-6">{{ session('error') }}</div>
        @endif

        @if(empty($cart))
            <div class="bg-second border border-gray-300 rounded-2xl p-12 text-center shadow-sm">
                <p class="text-gray-600 text-xl mb-4">Ваша корзина пока пуста</p>
                <a href="{{ route('home') }}" class="bg-accent text-white inline-block px-8 py-3 rounded-lg font-semibold hover:opacity-80 transition shadow-md">Перейти в каталог</a>
            </div>
        @else
            <div class="bg-white border border-gray-300 rounded-2xl overflow-hidden shadow-sm">
                <table class="w-full text-left">
                    <thead class="bg-second border-b border-gray-300 text-gray-700 text-sm uppercase tracking-wider">
                        <tr>
                            <th class="p-5 font-bold">Товар</th>
                            <th class="p-5 font-bold">Размер</th>
                            <th class="p-5 font-bold">Цена</th>
                            <th class="p-5 font-bold">Кол-во</th>
                            <th class="p-5 font-bold">Сумма</th>
                            <th class="p-5"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($cart as $id => $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-5">
                                    <div class="flex items-center gap-5">
                                        <div class="w-16 h-16 bg-gray-50 border border-gray-200 rounded-lg flex items-center justify-center p-2">
                                            <img src="{{ asset('storage/products/' . $item['image']) }}" class="w-full h-full object-contain">
                                        </div>
                                        <div>
                                            <div class="font-bold text-dark text-lg">{{ $item['name'] }}</div>
                                            <div class="text-sm text-gray-500">{{ $item['brand'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-5 text-gray-700 font-bold">{{ rtrim(rtrim($item['size'], '0'), '.') }}</td>
                                <td class="p-5 text-gray-600">{{ number_format($item['price'], 0, '', ' ') }} ₽</td>
                                <td class="p-5 text-dark font-bold">{{ $item['quantity'] }} шт.</td>
                                <td class="p-5 font-black text-dark">{{ number_format($item['price'] * $item['quantity'], 0, '', ' ') }} ₽</td>
                                <td class="p-5 text-right">
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-red-500 transition font-medium">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-8 flex justify-between items-center bg-second border border-gray-300 p-8 rounded-2xl shadow-sm">
                <div>
                    <p class="text-gray-600 text-sm mb-1 font-medium">Итого к оплате:</p>
                    <div class="text-4xl font-black text-dark">{{ number_format($total, 0, '', ' ') }} ₽</div>
                </div>
                <form action="{{ route('cart.checkout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-accent text-white px-10 py-4 rounded-xl text-lg font-bold hover:opacity-80 transition shadow-md">
                        Оформить заказ
                    </button>
                </form>
            </div>
        @endif
    </div>
</body>
</html>