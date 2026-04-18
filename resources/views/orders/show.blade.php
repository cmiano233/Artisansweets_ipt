@extends('layouts.app')

@section('title', 'Order Details - ' . $order->order_number)

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ url()->previous() }}" class="inline-flex items-center text-gray-600 hover:text-pink-600 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Orders
            </a>
        </div>

        <!-- Order Header -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-6">
            <div class="bg-gradient-to-r from-pink-500 to-purple-600 px-6 py-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-white">Order #{{ $order->order_number }}</h1>
                        <p class="text-pink-100 text-sm mt-1">Placed on {{ $order->created_at->format('F d, Y h:i A') }}</p>
                    </div>
                    <div>
                        <span class="px-4 py-2 text-sm font-semibold rounded-full 
                            @if($order->status == 'completed') bg-emerald-500 text-white
                            @elseif($order->status == 'processing') bg-blue-500 text-white
                            @elseif($order->status == 'cancelled') bg-red-500 text-white
                            @else bg-amber-500 text-white @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="p-6">
                <!-- Order Summary Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">Order Total</p>
                        <p class="text-2xl font-bold text-gray-900">₱{{ number_format($order->total, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Payment Method</p>
                        <p class="text-lg font-semibold text-gray-900">{{ ucfirst($order->payment_method) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Payment Status</p>
                        <p class="text-lg font-semibold text-gray-900">{{ ucfirst($order->payment_status) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items Table -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">Order Items</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Quantity</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Price</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($order->items as $item)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    @if($item->product->image)
                                        <img src="{{ filter_var($item->product->image, FILTER_VALIDATE_URL) ? $item->product->image : Storage::url($item->product->image) }}" 
                                             class="w-10 h-10 object-cover rounded-lg"
                                             onerror="this.src='https://placehold.co/100x100?text=No+Image'">
                                    @else
                                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $item->product->name }}</p>
                                        <p class="text-xs text-gray-500">SKU: {{ $item->product->sku ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center text-gray-900">{{ $item->quantity }}</td>
                            <td class="px-6 py-4 text-right text-gray-900">₱{{ number_format($item->price, 2) }}</td>
                            <td class="px-6 py-4 text-right font-semibold text-gray-900">₱{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="px-6 py-3 text-right font-medium text-gray-700">Subtotal:</td>
                            <td class="px-6 py-3 text-right font-semibold text-gray-900">₱{{ number_format($order->subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="px-6 py-2 text-right text-gray-600">Tax (12%):</td>
                            <td class="px-6 py-2 text-right text-gray-900">₱{{ number_format($order->tax, 2) }}</td>
                        </tr>
                        @if($order->shipping_fee > 0)
                        <tr>
                            <td colspan="3" class="px-6 py-2 text-right text-gray-600">Shipping Fee:</td>
                            <td class="px-6 py-2 text-right text-gray-900">₱{{ number_format($order->shipping_fee, 2) }}</td>
                        </tr>
                        @endif
                        <tr class="border-t border-gray-200">
                            <td colspan="3" class="px-6 py-3 text-right font-bold text-gray-900 text-lg">TOTAL:</td>
                            <td class="px-6 py-3 text-right font-bold text-pink-600 text-lg">₱{{ number_format($order->total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Shipping Information -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">Shipping Information</h2>
            </div>
            <div class="p-6">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Delivery Address</p>
                        <p class="text-gray-600 mt-1">{{ $order->shipping_address }}</p>
                        @if($order->notes)
                            <p class="text-sm text-gray-500 mt-2"><strong>Notes:</strong> {{ $order->notes }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons (for admin/staff) -->
        @if(auth()->user()->role == 'admin' || auth()->user()->role == 'staff')
        <div class="mt-6 flex justify-end">
            <form action="{{ route('orders.status', $order) }}" method="POST" class="inline">
                @csrf
                @method('PATCH')
                <div class="flex items-center space-x-3">
                    <select name="status" class="border rounded-lg px-4 py-2 focus:ring-pink-500 focus:border-pink-500">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-2 rounded-lg transition">
                        Update Status
                    </button>
                </div>
            </form>
        </div>
        @endif

    </div>
</div>
@endsection