<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LowStockNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $product;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('⚠️ Low Stock Alert: ' . $this->product->name)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('A product is running low on stock.')
            ->line('**Product:** ' . $this->product->name)
            ->line('**Current Stock:** ' . $this->product->stock_quantity)
            ->action('View Product', url('/admin/products/' . $this->product->id))
            ->line('Please reorder soon!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'current_stock' => $this->product->stock_quantity,
            'message' => 'Low stock alert for ' . $this->product->name
        ];
    }
}