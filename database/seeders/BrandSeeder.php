<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Str;

class BrandSeeder extends Seeder
{
    private array $brands = ['Iphone', 'Xiaomi', 'Samsung', 'Asus', 'Gigabyte', 'MSI'];
    public function run(): void
    {
        foreach ($this->brands as $brand) {
            Brand::create([
                'name' => $brand,
                'slug' => Str::slug($brand),
            ]);
        }
    }
}
