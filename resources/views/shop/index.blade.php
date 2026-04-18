@extends('layouts.app')

@section('title', 'Shop')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Our Products</h1>

        <!-- Category Filter -->
        <div class="flex flex-wrap gap-2 mb-6">
            <a href="{{ route('shop.index') }}" class="px-4 py-2 rounded-full text-sm {{ !request('category') ? 'bg-pink-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                All
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="px-4 py-2 rounded-full text-sm {{ request('category') == $cat->slug ? 'bg-pink-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                {{ $cat->name }}
            </a>
            @endforeach
        </div>

        @if($products->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
            <div class="bg-white rounded-lg shadow p-4">
                <div class="h-40 bg-gray-100 rounded flex items-center justify-center mb-4">
                    🍰
                </div>
                <h3 class="font-bold text-lg">{{ $product->name }}</h3>
                <p class="text-gray-500 text-sm">{{ Str::limit($product->description, 50) }}</p>
                <div class="flex justify-between items-center mt-3">
                    <span class="text-xl font-bold text-pink-600">₱{{ number_format($product->price, 2) }}</span>
                    <form action="{{ route('cart.add', $product) }}" method="POST">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded text-sm">
                            Add to Cart
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-6">
            {{ $products->links() }}
        </div>
        @else
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <p class="text-gray-500">No products found.</p>
        </div>
        @endif

    </div>
</div>
@endsection