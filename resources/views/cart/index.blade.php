@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Shopping Cart</h1>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($cartItems->count() > 0)
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Price</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @php $total = 0; @endphp
                            @foreach($cartItems as $item)
                            @php 
                                $subtotal = $item->product->price * $item->quantity;
                                $total += $subtotal;
                            @endphp
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $item->product->name }}</p>
                                        </div>
                                    </div>
                                 </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('cart.update', $item) }}" method="POST" class="inline-flex items-center space-x-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" 
                                               class="w-16 text-center border rounded-lg px-2 py-1">
                                        <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm">Update</button>
                                    </form>
                                 </div>
                                </td>
                                <td class="px-6 py-4 text-right">₱{{ number_format($item->product->price, 2) }}</td>
                                <td class="px-6 py-4 text-right font-semibold">₱{{ number_format($subtotal, 2) }}</td>
                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('cart.remove', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">
                                            Remove
                                        </button>
                                    </form>
                                 </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-6 py-3 text-right font-bold text-lg">Total:</td>
                                <td class="px-6 py-3 text-right font-bold text-pink-600 text-lg">₱{{ number_format($total, 2) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <!-- FIXED: Changed products.shop to shop.index -->
                <a href="{{ route('shop.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg transition">
                    Continue Shopping
                </a>
                <a href="{{ route('checkout') }}" class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-2 rounded-lg transition">
                    Proceed to Checkout
                </a>
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-sm p-12 text-center">
                <p class="text-gray-500">Your cart is empty</p>
                <!-- FIXED: Changed products.shop to shop.index -->
                <a href="{{ route('shop.index') }}" class="mt-4 inline-block bg-pink-600 hover:bg-pink-700 text-white px-6 py-2 rounded-lg transition">
                    Start Shopping
                </a>
            </div>
        @endif

    </div>
</div>
@endsection