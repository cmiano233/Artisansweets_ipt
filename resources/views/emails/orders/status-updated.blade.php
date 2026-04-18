@component('mail::message')
# Order Status Update

Hello **{{ $order->user->name }}**!

Your order **#{{ $order->order_number }}** has been updated.

## Status Change

| | |
|---|---|
| **Previous Status** | {{ ucfirst($oldStatus) }} |
| **New Status** | <span style="color: 
    @if($newStatus == 'completed') green
    @elseif($newStatus == 'processing') blue
    @elseif($newStatus == 'cancelled') red
    @else orange @endif">**{{ ucfirst($newStatus) }}**</span> |

## Order Summary

**Total Amount:** ₱{{ number_format($order->total, 2) }}

@if($newStatus == 'completed')
🎉 **Great news!** Your order is now complete and ready for delivery.
@elseif($newStatus == 'processing')
🔄 Your order is being processed and prepared.
@elseif($newStatus == 'cancelled')
⚠️ Your order has been cancelled. Please contact support for more information.
@else
⏳ Your order status has been updated. We'll notify you of further changes.
@endif

@component('mail::button', ['url' => route('orders.show', $order)])
View Your Order
@endcomponent

Thank you for shopping with **Artisan Sweets**! 🍰

Thanks,<br>
**Artisan Sweets Team**
@endcomponent