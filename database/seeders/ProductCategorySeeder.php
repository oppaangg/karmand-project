<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductCategory;

class ProductCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Kategori 1', 'description' => 'Deskripsi kategori 1', 'is_active' => true],
            ['name' => 'Kategori 2', 'description' => 'Deskripsi kategori 2', 'is_active' => true],
            ['name' => 'Kategori 3', 'description' => 'Deskripsi kategori 3', 'is_active' => true],
        ];
        
        foreach ($categories as $category) {
            ProductCategory::create($category);
        }
    }
}