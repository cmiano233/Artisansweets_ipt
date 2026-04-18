@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Checkout</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Order Summary -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="text-xl font-semibold mb-4">Order Summary</h2>
                
                @foreach($cartItems as $item)
                @php 
                    $price = $item->product->sale_price && $item->product->sale_price < $item->product->price 
                        ? $item->product->sale_price 
                        : $item->product->price;
                @endphp
                <div class="flex justify-between py-2 border-b">
                    <div>
                        <p class="font-medium">{{ $item->product->name }}</p>
                        <p class="text-sm text-gray-500">Qty: {{ $item->quantity }}</p>
                    </div>
                    <p class="font-semibold">₱{{ number_format($price * $item->quantity, 2) }}</p>
                </div>
                @endforeach
                
                <div class="flex justify-between mt-4 pt-4 border-t">
                    <span class="font-bold text-lg">Total:</span>
                    <span class="font-bold text-lg text-pink-600">₱{{ number_format($total, 2) }}</span>
                </div>
            </div>

            <!-- Shipping Form -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="text-xl font-semibold mb-4">Shipping Information</h2>
                
                <form action="{{ route('checkout.process') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Shipping Address *</label>
                        <textarea name="shipping_address" rows="3" required 
                                  class="w-full border rounded-lg px-3 py-2 focus:ring-pink-500 focus:border-pink-500">{{ old('shipping_address', auth()->user()->address) }}</textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Payment Method *</label>
                        <select name="payment_method" required class="w-full border rounded-lg px-3 py-2 focus:ring-pink-500 focus:border-pink-500">
                            <option value="cash">Cash on Delivery</option>
                            <option value="gcash">GCash</option>
                            <option value="card">Credit/Debit Card</option>
                        </select>
                    </div>
                    
                    <div class="flex space-x-3">
                        <a href="{{ route('cart.index') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 text-center py-2 rounded-lg transition">
                            Back to Cart
                        </a>
                        <button type="submit" class="flex-1 bg-pink-600 hover:bg-pink-700 text-white py-2 rounded-lg transition">
                            Place Order
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection