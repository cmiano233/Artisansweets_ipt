<?php

namespace App\Observers;

use App\Models\Product;
use App\Notifications\LowStockNotification;
use Illuminate\Support\Facades\Notification;

class ProductObserver
{
    public function updated(Product $product)
    {
        // Check if product stock is low
        if ($product->isLowStock() && $product->wasChanged('stock_quantity')) {
            $admins = \App\Models\User::where('role', 'admin')->get();
            
            Notification::send($admins, new LowStockNotification($product));
            
            \Log::info("Low stock alert sent for: {$product->name}");
        }
    }

    public function created(Product $product)
    {
        \Log::info("New product added: {$product->name}");
    }
}