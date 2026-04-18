<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing products
        $products = Product::all();
        
        if ($products->isEmpty()) {
            $this->command->error('No products found! Please add products first.');
            return;
        }

        // Get or create customer
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'Sample Customer',
                'email' => 'customer@example.com',
                'password' => bcrypt('password'),
                'role' => 'customer',
            ]);
        }

        // Sample orders with different amounts
        $orders = [
            // Completed Orders (These add to revenue)
            ['total' => 1250.00, 'status' => 'completed', 'payment' => 'cash', 'days_ago' => 1],
            ['total' => 890.00, 'status' => 'completed', 'payment' => 'gcash', 'days_ago' => 2],
            ['total' => 2340.00, 'status' => 'completed', 'payment' => 'cash', 'days_ago' => 3],
            ['total' => 550.00, 'status' => 'completed', 'payment' => 'card', 'days_ago' => 4],
            ['total' => 1675.00, 'status' => 'completed', 'payment' => 'cash', 'days_ago' => 5],
            ['total' => 3200.00, 'status' => 'completed', 'payment' => 'gcash', 'days_ago' => 6],
            ['total' => 890.00, 'status' => 'completed', 'payment' => 'cash', 'days_ago' => 7],
            ['total' => 4500.00, 'status' => 'completed', 'payment' => 'card', 'days_ago' => 8],
            ['total' => 1200.00, 'status' => 'completed', 'payment' => 'cash', 'days_ago' => 9],
            ['total' => 680.00, 'status' => 'completed', 'payment' => 'gcash', 'days_ago' => 10],
            ['total' => 2345.00, 'status' => 'completed', 'payment' => 'cash', 'days_ago' => 11],
            ['total' => 990.00, 'status' => 'completed', 'payment' => 'cash', 'days_ago' => 12],
            ['total' => 3100.00, 'status' => 'completed', 'payment' => 'gcash', 'days_ago' => 13],
            ['total' => 750.00, 'status' => 'completed', 'payment' => 'card', 'days_ago' => 14],
            
            // Pending Orders
            ['total' => 450.00, 'status' => 'pending', 'payment' => 'cash', 'days_ago' => 0],
            ['total' => 780.00, 'status' => 'pending', 'payment' => 'gcash', 'days_ago' => 0],
            ['total' => 320.00, 'status' => 'pending', 'payment' => 'cash', 'days_ago' => 1],
            
            // Processing Orders
            ['total' => 950.00, 'status' => 'processing', 'payment' => 'cash', 'days_ago' => 0],
            ['total' => 1120.00, 'status' => 'processing', 'payment' => 'card', 'days_ago' => 0],
            ['total' => 560.00, 'status' => 'processing', 'payment' => 'gcash', 'days_ago' => 1],
            
            // Today's Orders
            ['total' => 350.00, 'status' => 'completed', 'payment' => 'cash', 'days_ago' => 0],
            ['total' => 1200.00, 'status' => 'completed', 'payment' => 'gcash', 'days_ago' => 0],
            ['total' => 890.00, 'status' => 'pending', 'payment' => 'cash', 'days_ago' => 0],
        ];

        foreach ($orders as $orderData) {
            $date = Carbon::now()->subDays($orderData['days_ago']);
            
            $subtotal = $orderData['total'] / 1.12;
            $tax = round($subtotal * 0.12, 2);
            $total = $subtotal + $tax;
            
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'user_id' => $user->id,
                'subtotal' => round($subtotal, 2),
                'tax' => $tax,
                'shipping_fee' => 0,
                'total' => $orderData['total'],
                'status' => $orderData['status'],
                'payment_status' => $orderData['status'] == 'completed' ? 'paid' : 'pending',
                'payment_method' => $orderData['payment'],
                'shipping_address' => $user->address ?? '123 Sample St, Manila',
                'created_at' => $date,
                'updated_at' => $date,
            ]);
            
            // Add random items to order
            $randomProducts = $products->random(min(rand(1, 3), $products->count()));
            foreach ($randomProducts as $product) {
                $quantity = rand(1, 3);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                    'subtotal' => $product->price * $quantity,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
            }
        }

        $totalRevenue = Order::where('status', 'completed')->sum('total');
        $totalOrders = Order::count();
        
        $this->command->info('✅ Orders created successfully!');
        $this->command->info('📦 Total Orders: ' . $totalOrders);
        $this->command->info('💰 Total Revenue: ₱' . number_format($totalRevenue, 2));
    }
}