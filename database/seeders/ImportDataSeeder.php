<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductSize;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ImportDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->importUsers();
        $this->importProducts();
        $this->importStock();
        $this->importOrders();
        $this->fixSequences();
    }

    private function fixSequences(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("SELECT setval(pg_get_serial_sequence('orders', 'id'), coalesce(max(id), 1)) FROM orders");
            DB::statement("SELECT setval(pg_get_serial_sequence('order_items', 'id'), coalesce(max(id), 1)) FROM order_items");
        }
    }
    private function readCsv(string $filename): array
    {
        $path = database_path("data/{$filename}");

        if (!file_exists($path)) {
            $this->command->error("Файл не найден: {$path}");
            return [];
        }

        $data = [];
        if (($handle = fopen($path, 'r')) !== false) {
            $firstLine = fgets($handle);
            $delimiter = ',';
            if (strpos($firstLine, ';') !== false) $delimiter = ';';
            elseif (strpos($firstLine, "\t") !== false) $delimiter = "\t";
            
            rewind($handle);
            fgetcsv($handle, 1000, $delimiter);

            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false) {
                if (empty($row) || !isset($row[0]) || trim($row[0]) === '') {
                    continue;
                }
                $row = array_map(function($val) {
                    if (!mb_check_encoding($val, 'UTF-8')) {
                        return mb_convert_encoding($val, 'UTF-8', 'Windows-1251');
                    }
                    return $val;
                }, $row);

                $data[] = $row;
            }
            fclose($handle);
        }

        return $data;
    }

    private function importUsers(): void
    {
        $this->command->info('Импорт пользователей...');

        foreach ($this->readCsv('Users_import.csv') as $row) {
            if (count($row) < 5) {
                $this->command->warn("Пропущена строка в Users (не хватает колонок): " . implode(' | ', $row));
                continue;
            }

            $roleName = trim($row[4]);
            $role = match ($roleName) {
                'Администратор' => 'admin',
                'Менеджер' => 'manager',
                default => 'user',
            };

            User::updateOrCreate(
                ['login' => trim($row[3])],
                [
                    'last_name' => trim($row[0]),
                    'name' => trim($row[1]),
                    'middle_name' => trim($row[2]),
                    'email' => trim($row[3]) . '@example.com',
                    'password' => Hash::make('password'),
                    'role' => $role,
                ]
            );
        }
    }

    private function importProducts(): void
    {
        $this->command->info('Импорт товаров...');

        foreach ($this->readCsv('Products_import.csv') as $row) {
            if (count($row) < 8) {
                $this->command->warn("Пропущена строка в Products: " . implode(' | ', $row));
                continue;
            }

            $categoryName = trim($row[0]);
            if (empty($categoryName)) continue;

            $category = Category::firstOrCreate(['name' => $categoryName]);

            Product::updateOrCreate(
                [
                    'name' => trim($row[3]),
                    'brand' => trim($row[4]),
                ],
                [
                    'category_id' => $category->id,
                    'subcategory' => trim($row[1]),
                    'image' => trim($row[2]),
                    'price' => (float) str_replace(',', '.', trim($row[7])),
                    'description' => trim($row[5]),
                    'composition' => trim($row[6]),
                ]
            );
        }
    }

    private function importStock(): void
    {
        $this->command->info('Импорт остатков...');

        foreach ($this->readCsv('Stock_Items_import.csv') as $row) {
            if (count($row) < 4) {
                $this->command->warn("Пропущена строка в Stock: " . implode(' | ', $row));
                continue;
            }

            $product = Product::where('name', trim($row[0]))
                ->where('brand', trim($row[1]))
                ->first();

            if (!$product) continue;

            ProductSize::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'size' => (float) str_replace(',', '.', trim($row[2])),
                ],
                [
                    'quantity' => (int) trim($row[3]),
                ]
            );
        }
    }

    private function importOrders(): void
    {
        $this->command->info('Импорт заказов...');

        foreach ($this->readCsv('Orders_import.csv') as $row) {
            if (count($row) < 9) {
                $this->command->warn("Пропущена строка в Orders: " . implode(' | ', $row));
                continue;
            }

            $order = Order::firstOrCreate(
                ['id' => (int) trim($row[0])],
                [
                    'customer_name' => trim($row[2]),
                    'status' => 'new',
                ]
            );

            $product = Product::where('name', trim($row[4]))
                ->where('brand', trim($row[5]))
                ->first();

            if (!$product) continue;

            $size = ProductSize::where('product_id', $product->id)
                ->where('size', (float) str_replace(',', '.', trim($row[6])))
                ->first();

            if (!$size) continue;

            OrderItem::create([
                'order_id' => $order->id,
                'product_size_id' => $size->id,
                'quantity' => (int) trim($row[7]),
                'unit_price' => (float) str_replace(',', '.', trim($row[8])),
            ]);
        }

        Order::all()->each(fn (Order $order) => $order->recalcTotal());
    }
}