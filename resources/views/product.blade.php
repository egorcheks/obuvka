<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }}</title>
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
        
        <div class="mb-6 flex justify-between items-center border-b border-border pb-4">
            <a href="{{ route('home') }}" class="text-muted hover:text-white transition flex items-center gap-2">
                <span>←</span> Назад в каталог
            </a>
            @auth
                <a href="{{ route('cart.index') }}" class="bg-white text-black px-5 py-2.5 rounded-lg font-medium hover:bg-gray-200 transition">
                    Перейти в корзину
                </a>
            @endauth
        </div>

        <div class="bg-card border border-border p-8 rounded-2xl flex flex-col md:flex-row gap-8">
            <div class="w-full md:w-1/2 bg-dark rounded-xl p-6 flex items-center justify-center">
                <img src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-96 object-contain">
            </div>

            <div class="w-full md:w-1/2 flex flex-col">
                <h1 class="text-3xl font-bold text-white mb-2">{{ $product->name }}</h1>
                <p class="text-muted text-lg mb-4">{{ $product->brand }}</p>
                <p class="text-4xl font-black text-white mb-6">{{ number_format($product->price, 0, '', ' ') }} ₽</p>

                <div class="mb-6">
                    <h3 class="font-semibold text-white mb-2">Описание</h3>
                    <p class="text-muted text-sm leading-relaxed">{{ $product->description }}</p>
                </div>

                <div class="mb-8">
                    <h3 class="font-semibold text-white mb-2">Состав</h3>
                    <p class="text-muted text-sm">{{ $product->composition }}</p>
                </div>

                <h3 class="font-semibold text-white mb-3 text-lg border-t border-border pt-4">Выберите размер:</h3>
                
                @auth
                    <form action="{{ route('cart.add') }}" method="POST" class="mt-auto flex flex-col gap-4">
                        @csrf
                        <div class="flex gap-4">
                            <div class="flex-1">
                                <select name="product_size_id" class="w-full bg-dark border border-border text-white rounded-lg px-4 py-3 focus:outline-none focus:border-gray-500" required>
                                    <option value="" disabled selected>-- Размер --</option>
                                    @foreach($product->sizes as $size)
                                        @if($size->quantity > 0)
                                            <option value="{{ $size->id }}">
                                                {{ rtrim(rtrim($size->size, '0'), '.') }} (в наличии {{ $size->quantity }} шт.)
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="w-32">
                                <input type="number" name="quantity" value="1" min="1" class="w-full bg-dark border border-border text-white rounded-lg px-4 py-3 focus:outline-none focus:border-gray-500 text-center" required>
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-white text-black font-bold text-lg px-6 py-4 rounded-xl hover:bg-gray-200 transition">
                            Добавить в корзину
                        </button>
                    </form>
                @else
                    <div class="mt-auto">
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach($product->sizes as $size)
                                <span class="border border-border text-muted rounded-lg px-3 py-1 {{ $size->quantity == 0 ? 'opacity-30' : '' }}">
                                    {{ rtrim(rtrim($size->size, '0'), '.') }}
                                </span>
                            @endforeach
                        </div>
                        <p class="text-sm text-muted bg-dark p-4 rounded-xl border border-border text-center">
                            Чтобы купить, <a href="{{ route('login') }}" class="text-white underline font-semibold">войдите</a> в систему.
                        </p>
                    </div>
                @endauth

            </div>
        </div>
    </div>
</body>
</html>