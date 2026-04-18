<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Get category IDs
        $categories = Category::all()->keyBy('name');
        
        $products = [
            // ============= CAKES (10 products) =============
            ['name' => 'Chocolate Fudge Cake', 'category' => 'Cakes', 'price' => 450, 'sale_price' => 399, 'stock' => 25, 'featured' => true, 
             'desc' => 'Rich chocolate cake with fudge frosting and chocolate shavings'],
            ['name' => 'Red Velvet Cake', 'category' => 'Cakes', 'price' => 500, 'sale_price' => null, 'stock' => 18, 'featured' => true, 
             'desc' => 'Classic red velvet with cream cheese frosting'],
            ['name' => 'Carrot Cake', 'category' => 'Cakes', 'price' => 480, 'sale_price' => 420, 'stock' => 12, 'featured' => false, 
             'desc' => 'Moist carrot cake with walnuts and cream cheese frosting'],
            ['name' => 'Cheesecake', 'category' => 'Cakes', 'price' => 550, 'sale_price' => null, 'stock' => 15, 'featured' => true, 
             'desc' => 'Creamy New York style cheesecake with berry topping'],
            ['name' => 'Chocolate Mousse Cake', 'category' => 'Cakes', 'price' => 520, 'sale_price' => 470, 'stock' => 10, 'featured' => false, 
             'desc' => 'Light and airy chocolate mousse on chocolate cake base'],
            ['name' => 'Strawberry Shortcake', 'category' => 'Cakes', 'price' => 480, 'sale_price' => 430, 'stock' => 14, 'featured' => true, 
             'desc' => 'Fresh strawberries and whipped cream layered cake'],
            ['name' => 'Blueberry Cheesecake', 'category' => 'Cakes', 'price' => 580, 'sale_price' => 520, 'stock' => 8, 'featured' => true, 
             'desc' => 'Creamy cheesecake with blueberry swirl topping'],
            ['name' => 'Black Forest Cake', 'category' => 'Cakes', 'price' => 520, 'sale_price' => null, 'stock' => 11, 'featured' => false, 
             'desc' => 'Chocolate cake with cherries and whipped cream'],
            ['name' => 'Lemon Drizzle Cake', 'category' => 'Cakes', 'price' => 420, 'sale_price' => 380, 'stock' => 9, 'featured' => false, 
             'desc' => 'Tangy lemon cake with sweet glaze'],
            ['name' => 'Banana Walnut Cake', 'category' => 'Cakes', 'price' => 460, 'sale_price' => null, 'stock' => 13, 'featured' => false, 
             'desc' => 'Moist banana cake with crunchy walnuts'],
            
            // ============= CUPCAKES (10 products) =============
            ['name' => 'Vanilla Cupcake', 'category' => 'Cupcakes', 'price' => 65, 'sale_price' => null, 'stock' => 50, 'featured' => false, 
             'desc' => 'Classic vanilla cupcake with buttercream frosting'],
            ['name' => 'Chocolate Cupcake', 'category' => 'Cupcakes', 'price' => 65, 'sale_price' => null, 'stock' => 45, 'featured' => false, 
             'desc' => 'Rich chocolate cupcake with chocolate ganache'],
            ['name' => 'Red Velvet Cupcake', 'category' => 'Cupcakes', 'price' => 70, 'sale_price' => 60, 'stock' => 35, 'featured' => true, 
             'desc' => 'Red velvet cupcake with cream cheese frosting'],
            ['name' => 'Strawberry Cupcake', 'category' => 'Cupcakes', 'price' => 70, 'sale_price' => null, 'stock' => 40, 'featured' => false, 
             'desc' => 'Fresh strawberry cupcake with pink frosting'],
            ['name' => 'Caramel Cupcake', 'category' => 'Cupcakes', 'price' => 75, 'sale_price' => 65, 'stock' => 30, 'featured' => false, 
             'desc' => 'Salted caramel cupcake with caramel drizzle'],
            ['name' => 'Cookies & Cream Cupcake', 'category' => 'Cupcakes', 'price' => 80, 'sale_price' => null, 'stock' => 28, 'featured' => true, 
             'desc' => 'Oreo filled cupcake with cookies cream frosting'],
            ['name' => 'Matcha Cupcake', 'category' => 'Cupcakes', 'price' => 85, 'sale_price' => 75, 'stock' => 25, 'featured' => false, 
             'desc' => 'Japanese matcha green tea cupcake'],
            ['name' => 'Mango Cupcake', 'category' => 'Cupcakes', 'price' => 70, 'sale_price' => null, 'stock' => 32, 'featured' => false, 
             'desc' => 'Fresh mango filled cupcake with mango frosting'],
            ['name' => 'Peanut Butter Cupcake', 'category' => 'Cupcakes', 'price' => 75, 'sale_price' => null, 'stock' => 28, 'featured' => false, 
             'desc' => 'Peanut butter cupcake with chocolate frosting'],
            ['name' => 'Coconut Cupcake', 'category' => 'Cupcakes', 'price' => 70, 'sale_price' => 60, 'stock' => 30, 'featured' => false, 
             'desc' => 'Toasted coconut cupcake with coconut cream'],
            
            // ============= PASTRIES (8 products) =============
            ['name' => 'Butter Croissant', 'category' => 'Pastries', 'price' => 65, 'sale_price' => null, 'stock' => 40, 'featured' => false, 
             'desc' => 'Flaky butter croissant, perfect for breakfast'],
            ['name' => 'Danish Pastry', 'category' => 'Pastries', 'price' => 75, 'sale_price' => 65, 'stock' => 30, 'featured' => true, 
             'desc' => 'Filled with cream cheese and berry compote'],
            ['name' => 'Cinnamon Roll', 'category' => 'Pastries', 'price' => 80, 'sale_price' => null, 'stock' => 25, 'featured' => false, 
             'desc' => 'Soft cinnamon roll with cream cheese glaze'],
            ['name' => 'Apple Turnover', 'category' => 'Pastries', 'price' => 70, 'sale_price' => 60, 'stock' => 28, 'featured' => false, 
             'desc' => 'Flaky pastry filled with apple cinnamon filling'],
            ['name' => 'Chocolate Croissant', 'category' => 'Pastries', 'price' => 75, 'sale_price' => null, 'stock' => 35, 'featured' => true, 
             'desc' => 'Butter croissant with dark chocolate filling'],
            ['name' => 'Almond Croissant', 'category' => 'Pastries', 'price' => 85, 'sale_price' => 75, 'stock' => 20, 'featured' => false, 
             'desc' => 'Croissant filled with almond cream and sliced almonds'],
            ['name' => 'Pain au Chocolat', 'category' => 'Pastries', 'price' => 80, 'sale_price' => null, 'stock' => 22, 'featured' => false, 
             'desc' => 'French chocolate filled pastry'],
            ['name' => 'Fruit Danish', 'category' => 'Pastries', 'price' => 70, 'sale_price' => null, 'stock' => 25, 'featured' => false, 
             'desc' => 'Danish pastry topped with fresh fruits'],
            
            // ============= COOKIES (8 products) =============
            ['name' => 'Chocolate Chip Cookies', 'category' => 'Cookies', 'price' => 120, 'sale_price' => 99, 'stock' => 60, 'featured' => true, 
             'desc' => 'Classic chocolate chip cookies, 6 pieces per pack'],
            ['name' => 'Oatmeal Raisin Cookies', 'category' => 'Cookies', 'price' => 110, 'sale_price' => null, 'stock' => 45, 'featured' => false, 
             'desc' => 'Healthy oatmeal cookies with raisins, 6 pieces per pack'],
            ['name' => 'Double Chocolate Cookies', 'category' => 'Cookies', 'price' => 130, 'sale_price' => 110, 'stock' => 40, 'featured' => false, 
             'desc' => 'Double chocolate chip cookies, 6 pieces per pack'],
            ['name' => 'Peanut Butter Cookies', 'category' => 'Cookies', 'price' => 115, 'sale_price' => null, 'stock' => 50, 'featured' => false, 
             'desc' => 'Soft peanut butter cookies, 6 pieces per pack'],
            ['name' => 'Sugar Cookies', 'category' => 'Cookies', 'price' => 100, 'sale_price' => 90, 'stock' => 55, 'featured' => false, 
             'desc' => 'Buttery sugar cookies with sprinkles, 6 pieces'],
            ['name' => 'Macadamia White Chocolate', 'category' => 'Cookies', 'price' => 150, 'sale_price' => 130, 'stock' => 30, 'featured' => true, 
             'desc' => 'Premium macadamia with white chocolate, 6 pieces'],
            ['name' => 'Snickerdoodle Cookies', 'category' => 'Cookies', 'price' => 110, 'sale_price' => null, 'stock' => 45, 'featured' => false, 
             'desc' => 'Cinnamon sugar coated cookies, 6 pieces'],
            ['name' => 'Gingerbread Cookies', 'category' => 'Cookies', 'price' => 120, 'sale_price' => 100, 'stock' => 35, 'featured' => false, 
             'desc' => 'Spiced gingerbread cookies, 6 pieces'],
            
            // ============= BROWNIES (6 products) =============
            ['name' => 'Classic Brownies', 'category' => 'Brownies', 'price' => 250, 'sale_price' => 199, 'stock' => 35, 'featured' => true, 
             'desc' => 'Rich fudgy brownies with walnuts, 4 pieces per pack'],
            ['name' => 'Cheesecake Brownies', 'category' => 'Brownies', 'price' => 280, 'sale_price' => null, 'stock' => 28, 'featured' => false, 
             'desc' => 'Swirled with cream cheese for extra richness'],
            ['name' => 'Walnut Brownies', 'category' => 'Brownies', 'price' => 260, 'sale_price' => 230, 'stock' => 30, 'featured' => false, 
             'desc' => 'Loaded with walnuts and dark chocolate'],
            ['name' => 'Caramel Brownies', 'category' => 'Brownies', 'price' => 270, 'sale_price' => null, 'stock' => 25, 'featured' => false, 
             'desc' => 'Fudgy brownies with caramel swirl'],
            ['name' => 'Mint Chocolate Brownies', 'category' => 'Brownies', 'price' => 280, 'sale_price' => 250, 'stock' => 20, 'featured' => false, 
             'desc' => 'Refreshing mint with dark chocolate'],
            ['name' => 'Cookie Dough Brownies', 'category' => 'Brownies', 'price' => 300, 'sale_price' => null, 'stock' => 22, 'featured' => true, 
             'desc' => 'Brownies topped with cookie dough chunks'],
            
            // ============= PIES (6 products) =============
            ['name' => 'Apple Pie', 'category' => 'Pies', 'price' => 350, 'sale_price' => 299, 'stock' => 15, 'featured' => true, 
             'desc' => 'Classic apple pie with lattice crust'],
            ['name' => 'Blueberry Pie', 'category' => 'Pies', 'price' => 380, 'sale_price' => null, 'stock' => 12, 'featured' => false, 
             'desc' => 'Fresh blueberry pie with buttery crust'],
            ['name' => 'Pecan Pie', 'category' => 'Pies', 'price' => 420, 'sale_price' => 380, 'stock' => 10, 'featured' => false, 
             'desc' => 'Southern style pecan pie with caramel filling'],
            ['name' => 'Cherry Pie', 'category' => 'Pies', 'price' => 360, 'sale_price' => null, 'stock' => 14, 'featured' => false, 
             'desc' => 'Tart cherry pie with crumb topping'],
            ['name' => 'Key Lime Pie', 'category' => 'Pies', 'price' => 390, 'sale_price' => 350, 'stock' => 11, 'featured' => false, 
             'desc' => 'Tangy key lime pie with graham crust'],
            ['name' => 'Pumpkin Pie', 'category' => 'Pies', 'price' => 370, 'sale_price' => null, 'stock' => 13, 'featured' => false, 
             'desc' => 'Spiced pumpkin pie with whipped cream'],
            
            // ============= DONUTS (6 products) =============
            ['name' => 'Glazed Donut', 'category' => 'Donuts', 'price' => 45, 'sale_price' => null, 'stock' => 80, 'featured' => false, 
             'desc' => 'Classic glazed donut'],
            ['name' => 'Chocolate Donut', 'category' => 'Donuts', 'price' => 50, 'sale_price' => 45, 'stock' => 70, 'featured' => false, 
             'desc' => 'Chocolate frosted donut with sprinkles'],
            ['name' => 'Strawberry Donut', 'category' => 'Donuts', 'price' => 50, 'sale_price' => null, 'stock' => 65, 'featured' => false, 
             'desc' => 'Strawberry frosted donut'],
            ['name' => 'Boston Cream Donut', 'category' => 'Donuts', 'price' => 55, 'sale_price' => null, 'stock' => 55, 'featured' => true, 
             'desc' => 'Custard filled donut with chocolate glaze'],
            ['name' => 'Cinnamon Sugar Donut', 'category' => 'Donuts', 'price' => 45, 'sale_price' => 40, 'stock' => 75, 'featured' => false, 
             'desc' => 'Donut rolled in cinnamon sugar'],
            ['name' => 'Matcha Donut', 'category' => 'Donuts', 'price' => 60, 'sale_price' => null, 'stock' => 40, 'featured' => false, 
             'desc' => 'Green tea matcha glazed donut'],
            
            // ============= BREADS (6 products) =============
            ['name' => 'Sourdough Bread', 'category' => 'Breads', 'price' => 180, 'sale_price' => null, 'stock' => 20, 'featured' => false, 
             'desc' => 'Artisan sourdough bread loaf'],
            ['name' => 'Brioche', 'category' => 'Breads', 'price' => 150, 'sale_price' => 130, 'stock' => 25, 'featured' => false, 
             'desc' => 'Buttery brioche bread'],
            ['name' => 'Multigrain Bread', 'category' => 'Breads', 'price' => 160, 'sale_price' => null, 'stock' => 22, 'featured' => false, 
             'desc' => 'Healthy multigrain bread with seeds'],
            ['name' => 'Banana Bread', 'category' => 'Breads', 'price' => 200, 'sale_price' => 180, 'stock' => 18, 'featured' => true, 
             'desc' => 'Moist banana bread with walnuts'],
            ['name' => 'Cinnamon Raisin Bread', 'category' => 'Breads', 'price' => 170, 'sale_price' => null, 'stock' => 20, 'featured' => false, 
             'desc' => 'Swirled cinnamon raisin bread'],
            ['name' => 'Garlic Bread', 'category' => 'Breads', 'price' => 120, 'sale_price' => 100, 'stock' => 30, 'featured' => false, 
             'desc' => 'Toasted garlic bread with herbs'],
        ];

        // Image URLs for variety
        $imageUrls = [
            'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=300&h=300&fit=crop',
            'https://images.unsplash.com/photo-1588195538326-c5b1e9f80a1b?w=300&h=300&fit=crop',
            'https://images.unsplash.com/photo-1621303837174-89787a7d4729?w=300&h=300&fit=crop',
            'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=300&h=300&fit=crop',
            'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=300&h=300&fit=crop',
            'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=300&h=300&fit=crop',
            'https://images.unsplash.com/photo-1535920527002-b35e96722eb9?w=300&h=300&fit=crop',
            'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=300&h=300&fit=crop',
            'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=300&h=300&fit=crop',
            'https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?w=300&h=300&fit=crop',
        ];

        foreach ($products as $index => $product) {
            $category = $categories[$product['category']];
            
            Product::updateOrCreate(
                ['slug' => strtolower(str_replace(' ', '-', $product['name']))],
                [
                    'name' => $product['name'],
                    'slug' => strtolower(str_replace(' ', '-', $product['name'])),
                    'description' => $product['desc'],
                    'price' => $product['price'],
                    'sale_price' => $product['sale_price'],
                    'stock_quantity' => $product['stock'],
                    'category_id' => $category->id,
                    'is_active' => true,
                    'is_featured' => $product['featured'],
                    'image' => $imageUrls[$index % count($imageUrls)],
                ]
            );
        }

        $this->command->info('✅ Products created: ' . Product::count() . ' products');
    }
}