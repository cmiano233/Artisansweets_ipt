@component('mail::message')
# Order Confirmation

Hello **{{ $order->user->name }}**!

Thank you for your order from **Artisan Sweets**! 🍰

## Order Details

| | |
|---|---|
| **Order Number** | {{ $order->order_number }} |
| **Date** | {{ $order->created_at->format('F d, Y h:i A') }} |
| **Status** | {{ ucfirst($order->status) }} |

## Order Items

@component('mail::table')
| Product | Quantity | Price | Subtotal |
|---------|----------|-------|----------|
@foreach($order->items as $item)
| {{ $item->product->name }} | {{ $item->quantity }} | ₱{{ number_format($item->price, 2) }} | ₱{{ number_format($item->subtotal, 2) }} |
@endforeach
@endcomponent

## Order Summary

- **Subtotal:** ₱{{ number_format($order->subtotal, 2) }}
- **Tax (12%):** ₱{{ number_format($order->tax, 2) }}
- **Shipping Fee:** ₱{{ number_format($order->shipping_fee, 2) }}
- **Total:** ₱{{ number_format($order->total, 2) }}

## Shipping Address

{{ $order->shipping_address }}

@component('mail::button', ['url' => route('orders.show', $order)])
View Your Order
@endcomponent

Thank you for choosing Artisan Sweets!

**Estimated Delivery:** 2-3 business days

Thanks,<br>
**Artisan Sweets Team**
@endcomponent