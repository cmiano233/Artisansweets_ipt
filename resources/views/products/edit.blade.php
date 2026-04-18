@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Edit Product</h1>
                <a href="{{ route('products.index') }}" class="text-gray-500 hover:text-gray-700">← Back</a>
            </div>

            @if($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product Name *</label>
                        <input type="text" name="name" required value="{{ old('name', $product->name) }}" 
                               class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                        <select name="category_id" required class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description *</label>
                        <textarea name="description" rows="4" required 
                                  class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Price (₱) *</label>
                            <input type="number" name="price" step="0.01" required value="{{ old('price', $product->price) }}" 
                                   class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Sale Price (₱)</label>
                            <input type="number" name="sale_price" step="0.01" value="{{ old('sale_price', $product->sale_price) }}" 
                                   class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity *</label>
                            <input type="number" name="stock_quantity" required value="{{ old('stock_quantity', $product->stock_quantity) }}" 
                                   class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Product Image</label>
                            <input type="file" name="image" accept="image/*" 
                                   class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
                            @if($product->image && !filter_var($product->image, FILTER_VALIDATE_URL))
                                <div class="mt-2">
                                    <img src="{{ Storage::url($product->image) }}" class="w-20 h-20 object-cover rounded">
                                    <p class="text-xs text-gray-500 mt-1">Current image</p>
                                </div>
                            @elseif($product->image && filter_var($product->image, FILTER_VALIDATE_URL))
                                <div class="mt-2">
                                    <img src="{{ $product->image }}" class="w-20 h-20 object-cover rounded">
                                    <p class="text-xs text-gray-500 mt-1">Current image</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="mr-2">
                            <span class="text-sm text-gray-700">Active</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="mr-2">
                            <span class="text-sm text-gray-700">Featured Product</span>
                        </label>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <a href="{{ route('products.index') }}" class="px-4 py-2 border rounded-md hover:bg-gray-50">Cancel</a>
                        <button type="submit" class="px-4 py-2 bg-pink-600 text-white rounded-md hover:bg-pink-700">Update Product</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection