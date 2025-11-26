<?php
// database/seeders/ProductSeeder.php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'iPhone 15 Pro',
                'slug' => Str::slug('iPhone 15 Pro') . '-' . Str::random(6),
                'brand' => 'Apple',
                'category' => 'Смартфоны',
                'price' => 99990,
                'stock' => 15,
                'description' => 'Новый iPhone 15 Pro с титановым корпусом и камерой 48 МП',
                'specifications' => [
                    'Экран' => '6.1" Super Retina XDR',
                    'Процессор' => 'A17 Pro',
                    'Память' => '128 ГБ',
                    'Камера' => '48 МП + 12 МП + 12 МП'
                ],
                'is_active' => true
            ],
            [
                'name' => 'Samsung Galaxy S24',
                'slug' => Str::slug('Samsung Galaxy S24') . '-' . Str::random(6),
                'brand' => 'Samsung',
                'category' => 'Смартфоны',
                'price' => 79990,
                'stock' => 20,
                'description' => 'Флагманский смартфон Samsung с искусственным интеллектом',
                'specifications' => [
                    'Экран' => '6.2" Dynamic AMOLED 2X',
                    'Процессор' => 'Snapdragon 8 Gen 3',
                    'Память' => '256 ГБ',
                    'Камера' => '50 МП + 10 МП + 12 МП'
                ],
                'is_active' => true
            ],
            [
                'name' => 'MacBook Air M2',
                'slug' => Str::slug('MacBook Air M2') . '-' . Str::random(6),
                'brand' => 'Apple',
                'category' => 'Ноутбуки',
                'price' => 129990,
                'stock' => 8,
                'description' => 'Ультратонкий ноутбук с чипом M2 и дисплеем Liquid Retina',
                'specifications' => [
                    'Экран' => '13.6" Liquid Retina',
                    'Процессор' => 'Apple M2',
                    'Память' => '8 ГБ',
                    'SSD' => '256 ГБ'
                ],
                'is_active' => true
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'slug' => Str::slug('Sony WH-1000XM5') . '-' . Str::random(6),
                'brand' => 'Sony',
                'category' => 'Наушники',
                'price' => 34990,
                'stock' => 25,
                'description' => 'Беспроводные наушники с шумоподавлением',
                'specifications' => [
                    'Тип' => 'Накладные',
                    'Шумоподавление' => 'Активное',
                    'Аккумулятор' => '30 часов',
                    'Bluetooth' => '5.2'
                ],
                'is_active' => true
            ],
            [
                'name' => 'PlayStation 5',
                'slug' => Str::slug('PlayStation 5') . '-' . Str::random(6),
                'brand' => 'Sony',
                'category' => 'Игровые консоли',
                'price' => 59990,
                'stock' => 5,
                'description' => 'Игровая консоль нового поколения',
                'specifications' => [
                    'Процессор' => 'AMD Ryzen Zen 2',
                    'Память' => '16 ГБ GDDR6',
                    'SSD' => '825 ГБ',
                    '4K' => 'Поддержка 4K 120Hz'
                ],
                'is_active' => true
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}