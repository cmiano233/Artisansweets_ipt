<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Cakes',
                'slug' => 'cakes',
                'description' => 'Delicious homemade cakes perfect for any occasion - birthdays, anniversaries, or just because!',
                'is_active' => true,
                'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'Cupcakes',
                'slug' => 'cupcakes',
                'description' => 'Perfect single-serve cakes with delicious frosting and toppings',
                'is_active' => true,
                'image' => 'https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'Pastries',
                'slug' => 'pastries',
                'description' => 'Fresh baked pastries made daily with premium ingredients',
                'is_active' => true,
                'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'Cookies',
                'slug' => 'cookies',
                'description' => 'Crunchy and soft cookies in various flavors - chocolate chip, oatmeal raisin, and more!',
                'is_active' => true,
                'image' => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'Brownies',
                'slug' => 'brownies',
                'description' => 'Rich chocolate brownies with walnuts and fudge topping',
                'is_active' => true,
                'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'Pies',
                'slug' => 'pies',
                'description' => 'Homemade fruit and cream pies with buttery crust',
                'is_active' => true,
                'image' => 'https://images.unsplash.com/photo-1535920527002-b35e96722eb9?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'Donuts',
                'slug' => 'donuts',
                'description' => 'Fresh glazed donuts with various toppings',
                'is_active' => true,
                'image' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=400&h=300&fit=crop'
            ],
            [
                'name' => 'Breads',
                'slug' => 'breads',
                'description' => 'Freshly baked artisan breads',
                'is_active' => true,
                'image' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400&h=300&fit=crop'
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('Categories created: ' . Category::count() . ' categories');
    }
}