<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class="p-8">
    <div class="max-w-5xl mx-auto">
        <a href="{{ route('home') }}" class="text-custom-muted hover:text-white transition flex items-center gap-2 mb-6">
            <span>←</span> Вернуться в каталог
        </a>
        <h1 class="text-4xl font-extrabold mb-8">Ваша корзина</h1>

        @if(session('success'))
            <div class="bg-green-900/50 border border-green-500 text-green-200 p-4 rounded-xl mb-6">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-900/50 border border-red-500 text-red-200 p-4 rounded-xl mb-6">{{ session('error') }}</div>
        @endif

        @if(empty($cart))
            <div class="bg-custom-card rounded-2xl p-12 text-center">
                <p class="text-custom-muted text-xl mb-4">Ваша корзина пока пуста</p>
                <a href="{{ route('home') }}" class="btn-custom inline-block px-6 py-3 rounded-lg font-semibold">Перейти в каталог</a>
            </div>
        @else
            <div class="bg-custom-card rounded-2xl overflow-hidden">
                <table class="w-full text-left">
                    <thead class="border-b text-custom-muted text-sm uppercase tracking-wider" style="background-color: var(--bg-main); border-color: var(--border-color);">
                        <tr>
                            <th class="p-5 font-semibold">Товар</th>
                            <th class="p-5 font-semibold">Размер</th>
                            <th class="p-5 font-semibold">Цена</th>
                            <th class="p-5 font-semibold">Кол-во</th>
                            <th class="p-5 font-semibold">Сумма</th>
                            <th class="p-5"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="border-color: var(--border-color);">
                        @foreach($cart as $id => $item)
                            <tr class="hover:opacity-80 transition">
                                <td class="p-5">
                                    <div class="flex items-center gap-5">
                                        <div class="w-16 h-16 rounded-lg flex items-center justify-center p-2" style="background-color: var(--bg-main);">
                                            <img src="{{ asset('storage/products/' . $item['image']) }}" class="w-full h-full object-contain">
                                        </div>
                                        <div>
                                            <div class="font-bold text-lg">{{ $item['name'] }}</div>
                                            <div class="text-sm text-custom-muted">{{ $item['brand'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-5 font-medium">{{ rtrim(rtrim($item['size'], '0'), '.') }}</td>
                                <td class="p-5 text-custom-muted">{{ number_format($item['price'], 0, '', ' ') }} ₽</td>
                                <td class="p-5 font-bold">{{ $item['quantity'] }} шт.</td>
                                <td class="p-5 font-bold">{{ number_format($item['price'] * $item['quantity'], 0, '', ' ') }} ₽</td>
                                <td class="p-5 text-right">
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-custom-muted hover:text-red-400 transition">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-8 flex justify-between items-center bg-custom-card p-8 rounded-2xl">
                <div>
                    <p class="text-custom-muted text-sm mb-1">Итого к оплате:</p>
                    <div class="text-4xl font-black">{{ number_format($total, 0, '', ' ') }} ₽</div>
                </div>
                <form action="{{ route('cart.checkout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-custom px-10 py-4 rounded-xl text-lg font-bold shadow-lg shadow-white/5">Оформить заказ</button>
                </form>
            </div>
        @endif
    </div>
</body>
</html>