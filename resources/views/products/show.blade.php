@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('products.index') }}" class="inline-flex items-center text-gray-600 hover:text-pink-600 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Products
            </a>
        </div>

        <!-- Product Details Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="md:flex">
                <!-- Product Image -->
                <div class="md:w-1/2">
                    @if($product->image)
                        <img src="{{ filter_var($product->image, FILTER_VALIDATE_URL) ? $product->image : Storage::url($product->image) }}" 
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover"
                             style="min-height: 400px;"
                             onerror="this.src='https://placehold.co/600x400?text={{ urlencode($product->name) }}'">
                    @else
                        <div class="w-full h-96 bg-gradient-to-br from-pink-100 to-purple-100 flex items-center justify-center">
                            <svg class="w-24 h-24 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="md:w-1/2 p-6 md:p-8">
                    <!-- Category Badge -->
                    <div class="mb-4">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                            {{ $product->category->name ?? 'Uncategorized' }}
                        </span>
                        @if($product->is_featured)
                            <span class="ml-2 px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                Featured
                            </span>
                        @endif
                        <span class="ml-2 px-3 py-1 text-xs font-semibold rounded-full {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                    <!-- Product Name -->
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>

                    <!-- Price -->
                    <div class="mb-4">
                        @if($product->sale_price && $product->sale_price < $product->price)
                            <span class="text-3xl font-bold text-green-600">₱{{ number_format($product->sale_price, 2) }}</span>
                            <span class="text-lg line-through text-gray-400 ml-2">₱{{ number_format($product->price, 2) }}</span>
                            <span class="ml-2 px-2 py-1 text-xs bg-red-100 text-red-600 rounded-full">Sale!</span>
                        @else
                            <span class="text-3xl font-bold text-pink-600">₱{{ number_format($product->price, 2) }}</span>
                        @endif
                    </div>

                    <!-- Stock Status -->
                    <div class="mb-4">
                        @if($product->stock_quantity <= 0)
                            <div class="flex items-center text-red-600">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="font-semibold">Out of Stock</span>
                            </div>
                        @elseif($product->stock_quantity <= 5)
                            <div class="flex items-center text-yellow-600">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                <span class="font-semibold">Low Stock: {{ $product->stock_quantity }} left</span>
                            </div>
                        @else
                            <div class="flex items-center text-green-600">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="font-semibold">In Stock: {{ $product->stock_quantity }} available</span>
                            </div>
                        @endif
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Description</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                    </div>

                    <!-- Product Info Table -->
                    <div class="border-t border-gray-100 pt-4 mb-6">
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <span class="text-gray-500">Product ID:</span>
                                <span class="text-gray-900 font-medium ml-2">#{{ $product->id }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">SKU:</span>
                                <span class="text-gray-900 font-medium ml-2">{{ $product->sku ?? 'N/A' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Category:</span>
                                <span class="text-gray-900 font-medium ml-2">{{ $product->category->name ?? 'N/A' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Added on:</span>
                                <span class="text-gray-900 font-medium ml-2">{{ $product->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-3">
                        <a href="{{ route('products.edit', $product) }}" 
                           class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center px-4 py-2 rounded-lg transition">
                            Edit Product
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition"
                                    onclick="return confirm('Delete {{ $product->name }}? This action cannot be undone.')">
                                Delete Product
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection