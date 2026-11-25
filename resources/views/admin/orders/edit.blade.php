<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование заказа №{{ $order->id }}</title>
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
    <div class="max-w-xl mx-auto">
        <a href="{{ route('admin.orders.index') }}" class="text-muted hover:text-white transition flex items-center gap-2 mb-6">
            <span>←</span> Назад к списку
        </a>
        
        <div class="bg-card border border-border p-8 rounded-2xl">
            <h1 class="text-2xl font-bold mb-6 border-b border-border pb-4">Редактирование заказа №{{ $order->id }}</h1>
            
            <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-8">
                    <label class="block text-muted font-semibold mb-3">Статус заказа</label>
                    <select name="status" class="w-full bg-dark border border-border text-white rounded-xl px-4 py-3 focus:outline-none focus:border-gray-500">
                        <option value="new" @selected($order->status == 'new')>Новый</option>
                        <option value="processing" @selected($order->status == 'processing')>В обработке</option>
                        <option value="done" @selected($order->status == 'done')>Выполнен</option>
                        <option value="canceled" @selected($order->status == 'canceled')>Отменен</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-white text-black font-bold text-lg px-6 py-4 rounded-xl hover:bg-gray-200 transition">
                    Сохранить изменения
                </button>
            </form>
        </div>
    </div>
</body>
</html>