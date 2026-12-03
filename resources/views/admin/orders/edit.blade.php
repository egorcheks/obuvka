<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование заказа №{{ $order->id }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-main text-dark p-8 min-h-screen">
    <div class="max-w-xl mx-auto">
        <div class="mb-6 border-b-2 border-accent pb-4">
            <a href="{{ route('admin.orders.index') }}" class="text-gray-600 hover:text-dark transition flex items-center gap-2 font-medium">
                <span>←</span> Назад к списку
            </a>
        </div>
        
        <div class="bg-white border border-gray-300 p-8 rounded-2xl shadow-sm">
            <h1 class="text-2xl font-bold mb-6 border-b border-gray-200 pb-4">Редактирование заказа №{{ $order->id }}</h1>
            
            <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-8">
                    <label class="block text-gray-700 font-bold mb-3">Статус заказа</label>
                    <select name="status" class="w-full bg-white border border-gray-300 text-dark rounded-xl px-4 py-3 focus:outline-none focus:border-accent font-medium">
                        <option value="new" @selected($order->status == 'new')>Новый</option>
                        <option value="processing" @selected($order->status == 'processing')>В обработке</option>
                        <option value="done" @selected($order->status == 'done')>Выполнен</option>
                        <option value="canceled" @selected($order->status == 'canceled')>Отменен</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-accent text-white font-bold text-lg px-6 py-4 rounded-xl hover:opacity-80 transition shadow-md">
                    Сохранить изменения
                </button>
            </form>
        </div>
    </div>
</body>
</html>