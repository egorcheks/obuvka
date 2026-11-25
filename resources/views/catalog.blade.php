<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Чудо Обувь — Каталог</title>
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
    
    <div class="flex justify-between items-center mb-8 border-b border-border pb-6">
        <h1 class="text-4xl font-extrabold tracking-tight">Чудо Обувь</h1>
        <div class="flex gap-3">
            @auth
                @if(in_array(auth()->user()->role, ['admin', 'manager']))
                    <a href="{{ route('admin.orders.index') }}" class="bg-purple-600 text-white px-5 py-2.5 rounded-lg font-medium hover:bg-purple-700 transition">Админ-панель</a>
                @endif
                <a href="{{ route('cart.index') }}" class="bg-white text-black px-5 py-2.5 rounded-lg font-medium hover:bg-gray-200 transition">Корзина</a>
                <a href="{{ route('orders.index') }}" class="border border-border bg-card text-white px-5 py-2.5 rounded-lg font-medium hover:bg-gray-800 transition">Мои заказы</a>
            @else
                <a href="{{ route('login') }}" class="bg-white text-black px-5 py-2.5 rounded-lg font-medium hover:bg-gray-200 transition">Войти</a>
            @endauth
        </div>
    </div>

    @auth
        <form method="GET" action="{{ route('home') }}" class="bg-card border border-border mb-8 flex gap-3 flex-wrap p-4 rounded-xl">
            <input type="text" name="q" placeholder="Поиск по названию..." value="{{ request('q') }}" class="bg-dark border border-border text-white rounded-lg px-4 py-2.5 w-64 focus:outline-none focus:border-gray-500">
            <select name="category_id" class="bg-dark border border-border text-white rounded-lg px-4 py-2.5 focus:outline-none">
                <option value="">Все категории</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="bg-white text-black px-6 py-2.5 rounded-lg font-semibold hover:bg-gray-200 transition">Найти</button>
            <a href="{{ route('home') }}" class="text-muted hover:text-white px-4 py-2.5 transition">Сбросить</a>
        </form>
    @endauth

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-card border border-border p-5 rounded-2xl flex flex-col group transition hover:border-gray-500">
                <div class="bg-dark rounded-xl p-4 mb-5 h-56 flex items-center justify-center overflow-hidden">
                    <img src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-contain group-hover:scale-105 transition duration-300">
                </div>

                <h2 class="font-bold text-lg text-white leading-tight mb-1">{{ $product->name }}</h2>
                <p class="text-muted text-sm mb-4">{{ $product->brand }}</p>
                <p class="text-2xl font-black text-white mt-auto mb-4">{{ number_format($product->price, 0, '', ' ') }} ₽</p>

                <a href="{{ route('catalog.show', $product) }}" class="block text-center border border-border px-4 py-2.5 rounded-lg hover:bg-gray-800 transition">Подробнее</a>
            </div>
        @empty
            <div class="col-span-4 text-center text-muted py-10 text-lg">Товары не найдены.</div>
        @endforelse
    </div>

    <div class="mt-10">{{ $products->links() }}</div>
</body>
</html>