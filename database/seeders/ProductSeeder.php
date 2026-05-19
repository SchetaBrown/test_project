<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    private array $products = [
        [
            'name' => 'XR 128GB',
            'description' => 'Супер классный айфон сука',
            'price' => 34999.50,
            'brand_id' => 1,
            'category_id' => 1,
        ],
        [
            'name' => 'HR 120',
            'description' => 'Супер классный комп сука',
            'price' => 83999.50,
            'brand_id' => 6,
            'category_id' => 2,
        ],
        [
            'name' => '15 Pro',
            'description' => 'Флагманский смартфон с титановым корпусом и чипом A17 Pro',
            'price' => 99999.00,
            'brand_id' => 1,
            'category_id' => 1,
        ],
        [
            'name' => '14',
            'description' => 'Мощный смартфон с отличной камерой и длительным временем работы',
            'price' => 64999.00,
            'brand_id' => 1,
            'category_id' => 1,
        ],
        [
            'name' => '13 Pro',
            'description' => 'Флагманский смартфон с камерой Leica и быстрой зарядкой 120W',
            'price' => 54999.00,
            'brand_id' => 2,
            'category_id' => 1,
        ],
        [
            'name' => 'Redmi Note 13',
            'description' => 'Доступный смартфон с большим экраном и ёмким аккумулятором',
            'price' => 24999.00,
            'brand_id' => 2,
            'category_id' => 1,
        ],
        [
            'name' => 'Galaxy S24 Ultra',
            'description' => 'Самый мощный Galaxy с AI-функциями и стилусом S Pen',
            'price' => 114999.00,
            'brand_id' => 3,
            'category_id' => 1,
        ],
        [
            'name' => 'Galaxy A54',
            'description' => 'Средний сегмент с отличным дисплеем и защитой от воды',
            'price' => 34999.00,
            'brand_id' => 3,
            'category_id' => 1,
        ],
        [
            'name' => 'ROG Phone 7',
            'description' => 'Игровой смартфон с улучшенной системой охлаждения',
            'price' => 79999.00,
            'brand_id' => 4,
            'category_id' => 1,
        ],
        [
            'name' => 'Zenfone 10',
            'description' => 'Компактный флагман с мощным процессором Snapdragon',
            'price' => 59999.00,
            'brand_id' => 4,
            'category_id' => 1,
        ],
        [
            'name' => 'Katana 15',
            'description' => 'Игровой ноутбук с RTX 4060 и процессором Intel Core i7',
            'price' => 119999.00,
            'brand_id' => 6,
            'category_id' => 3,
        ],
        [
            'name' => 'Stealth 14',
            'description' => 'Тонкий и мощный ноутбук для игр и работы',
            'price' => 149999.00,
            'brand_id' => 6,
            'category_id' => 3,
        ],
        [
            'name' => 'Asus ROG Zephyrus G14',
            'description' => 'Компактный игровой ноутбук с дисплеем 120Hz',
            'price' => 134999.00,
            'brand_id' => 4,
            'category_id' => 3,
        ],
        [
            'name' => 'Aorus 17',
            'description' => 'Игровой ноутбук с механической клавиатурой',
            'price' => 159999.00,
            'brand_id' => 5,
            'category_id' => 3,
        ],
        [
            'name' => 'G5',
            'description' => 'Доступный игровой ноутбук для старта',
            'price' => 89999.00,
            'brand_id' => 5,
            'category_id' => 3,
        ],
        [
            'name' => 'Aero 16',
            'description' => 'Ноутбук для творчества с отличной цветопередачей',
            'price' => 129999.00,
            'brand_id' => 5,
            'category_id' => 3,
        ],
        [
            'name' => 'TUF Gaming F15',
            'description' => 'Надёжный игровой ноутбук с усиленным корпусом',
            'price' => 104999.00,
            'brand_id' => 4,
            'category_id' => 3,
        ],
    ];
    public function run(): void
    {
        foreach ($this->products as $product) {
            Product::create($product);
        }
    }
}
