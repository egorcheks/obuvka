<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Чудо Обувь — Каталог</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-main text-dark p-8">
    
    <div class="flex justify-between items-center mb-8 border-b-2 border-accent pb-6">
        <div class="flex items-center gap-4">
            <img src="{{ asset('images/logo.png') }}" alt="Логотип" class="h-16 w-auto object-contain">
            <h1 class="text-4xl font-extrabold tracking-tight">Чудо Обувь</h1>
        </div>
        <div class="flex gap-3">
            @auth
                @if(in_array(auth()->user()->role, ['admin', 'manager']))
                    <a href="{{ route('admin.orders.index') }}" class="bg-accent text-white px-5 py-2.5 rounded-lg font-medium hover:opacity-80 transition">Админ-панель</a>
                @endif
                <a href="{{ route('cart.index') }}" class="bg-accent text-white px-5 py-2.5 rounded-lg font-medium hover:opacity-80 transition">Корзина</a>
                <a href="{{ route('orders.index') }}" class="bg-second text-dark px-5 py-2.5 rounded-lg font-medium hover:bg-gray-200 transition border border-accent">Мои заказы</a>
                
                <form method="POST" action="{{ route('logout') }}" class="inline-block m-0">
                    @csrf
                    <button type="submit" class="bg-gray-200 text-gray-800 px-5 py-2.5 rounded-lg font-medium hover:bg-gray-300 transition">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="bg-accent text-white px-5 py-2.5 rounded-lg font-medium hover:opacity-80 transition">Войти</a>
            @endauth
        </div>
    </div>

    @auth
        <form method="GET" action="{{ route('home') }}" class="bg-second mb-8 flex gap-3 flex-wrap p-4 rounded-xl border border-accent">
            <input type="text" name="q" placeholder="Поиск по названию..." value="{{ request('q') }}" class="bg-white border border-gray-300 text-dark rounded-lg px-4 py-2.5 w-64 focus:outline-none focus:border-accent">
            <select name="category_id" class="bg-white border border-gray-300 text-dark rounded-lg px-4 py-2.5 focus:outline-none focus:border-accent">
                <option value="">Все категории</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-accent text-white px-6 py-2.5 rounded-lg font-semibold hover:opacity-80 transition">Найти</button>
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-dark px-4 py-2.5 transition">Сбросить</a>
        </form>
    @endauth

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            
            @php
                $totalQty = $product->sizes->sum('quantity');
                $cardBg = $totalQty <= 3 ? 'bg-alert' : 'bg-second';
            @endphp

            <div class="{{ $cardBg }} p-5 rounded-2xl flex flex-col border border-gray-300 transition hover:shadow-lg">
                <div class="bg-white rounded-xl p-4 mb-5 h-56 flex items-center justify-center overflow-hidden">
                    <img src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-contain">
                </div>

                <h2 class="font-bold text-lg leading-tight mb-1 text-dark">{{ $product->name }}</h2>
                <p class="text-gray-700 text-sm mb-4">{{ $product->brand }}</p>
                <p class="text-2xl font-black mt-auto mb-4 text-dark">{{ number_format($product->price, 0, '', ' ') }} ₽</p>

                <a href="{{ route('catalog.show', $product) }}" class="block text-center bg-white text-dark px-4 py-2.5 rounded-lg border border-gray-300 hover:bg-gray-100 transition font-semibold">
                    Подробнее
                </a>
            </div>
        @empty
            <div class="col-span-4 text-center text-gray-500 py-10 text-lg">Товары не найдены.</div>
        @endforelse
    </div>

    <div class="mt-10">{{ $products->links() }}</div>
</body>
</html>