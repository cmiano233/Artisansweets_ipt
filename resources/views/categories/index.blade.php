@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header with Stats -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Categories</h1>
                <p class="text-sm text-gray-500 mt-1">Manage your product categories</p>
            </div>
            <a href="{{ route('categories.create') }}" class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-lg transition flex items-center space-x-2 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>Add Category</span>
            </a>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg mb-4 shadow-sm">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow-sm p-4 text-center border border-gray-100 hover:shadow-md transition">
                <p class="text-2xl font-bold text-pink-600">{{ $categories->count() }}</p>
                <p class="text-sm text-gray-500">Total Categories</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 text-center border border-gray-100 hover:shadow-md transition">
                <p class="text-2xl font-bold text-green-600">
                    {{ $categories->where('is_active', true)->count() }}
                </p>
                <p class="text-sm text-gray-500">Active Categories</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 text-center border border-gray-100 hover:shadow-md transition">
                <p class="text-2xl font-bold text-blue-600">
                    {{ App\Models\Product::count() }}
                </p>
                <p class="text-sm text-gray-500">Total Products</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 text-center border border-gray-100 hover:shadow-md transition">
                <p class="text-2xl font-bold text-yellow-600">
                    {{ $categories->sum(function($c) { return $c->products->count(); }) }}
                </p>
                <p class="text-sm text-gray-500">Products in Categories</p>
            </div>
        </div>

        <!-- Search and Filter Bar -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6 border border-gray-100">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search Category</label>
                    <div class="relative">
                        <input type="text" 
                               placeholder="Search categories..." 
                               id="searchInput"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 pl-10 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                        <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Filter by Status</label>
                    <select id="statusFilter" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
                        <option value="all">All Categories</option>
                        <option value="active">Active Only</option>
                        <option value="inactive">Inactive Only</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Categories Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="categoriesGrid">
            @forelse($categories as $category)
            <div class="category-card bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100 hover:shadow-lg transition-all duration-300"
                 data-name="{{ strtolower($category->name) }}"
                 data-status="{{ $category->is_active ? 'active' : 'inactive' }}">
                
                <!-- Category Header -->
                <div class="bg-gradient-to-r from-pink-50 to-purple-50 p-5 border-b border-gray-100">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h2 class="text-xl font-bold text-gray-900 capitalize">{{ $category->name }}</h2>
                            <p class="text-gray-600 text-sm mt-1">{{ $category->description ?? 'No description available' }}</p>
                        </div>
                        <div class="flex items-center space-x-2 ml-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $category->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $category->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <a href="{{ route('categories.edit', $category) }}" class="text-blue-500 hover:text-blue-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Delete this category?')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Products List -->
                <div class="p-5">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">Products in this category:</h3>
                    <div class="space-y-2">
                        @forelse($category->products as $product)
                            <a href="{{ route('products.show', $product->slug) }}" 
                               class="product-item block p-3 hover:bg-pink-50 rounded-lg transition group cursor-pointer">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3 flex-1">
                                        <!-- Product Image Thumbnail -->
                                        <div class="w-12 h-12 flex-shrink-0">
                                            @if($product->image)
                                                <img src="{{ filter_var($product->image, FILTER_VALIDATE_URL) ? $product->image : Storage::url($product->image) }}" 
                                                     class="w-12 h-12 object-cover rounded-lg"
                                                     onerror="this.src='https://placehold.co/100x100?text=No+Image'">
                                            @else
                                                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <!-- Product Info -->
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-900 group-hover:text-pink-600 transition">{{ $product->name }}</p>
                                            <div class="flex items-center space-x-2 mt-1">
                                                <p class="text-sm font-semibold text-pink-600">₱{{ number_format($product->price, 2) }}</p>
                                                @if($product->stock_quantity <= 0)
                                                    <span class="text-xs text-red-500">Out of Stock</span>
                                                @elseif($product->stock_quantity <= 5)
                                                    <span class="text-xs text-yellow-500">{{ $product->stock_quantity }} left</span>
                                                @else
                                                    <span class="text-xs text-green-500">In Stock</span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <!-- View Icon -->
                                        <svg class="w-5 h-5 text-gray-400 group-hover:text-pink-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-6 text-gray-500">
                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                <p class="text-sm">No products in this category yet</p>
                                <a href="{{ route('products.create') }}" class="text-sm text-pink-500 hover:text-pink-600 mt-2 inline-block">Add Product</a>
                            </div>
                        @endforelse
                    </div>
                    
                    <!-- Product Count -->
                    @if($category->products->count() > 0)
                    <div class="mt-3 pt-2 text-right">
                        <span class="text-xs text-gray-400">{{ $category->products->count() }} item(s)</span>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-2 text-center py-12">
                <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <p class="mt-4 text-gray-500">No categories yet</p>
                <a href="{{ route('categories.create') }}" class="mt-4 inline-flex items-center text-pink-600 hover:text-pink-500">
                    Add your first category
                </a>
            </div>
            @endforelse
        </div>
        
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Search functionality
    function filterCategories() {
        let searchValue = document.getElementById('searchInput').value.toLowerCase();
        let statusValue = document.getElementById('statusFilter').value;
        let cards = document.querySelectorAll('.category-card');
        
        cards.forEach(card => {
            let name = card.getAttribute('data-name');
            let status = card.getAttribute('data-status');
            
            let showBySearch = name.includes(searchValue);
            let showByStatus = (statusValue === 'all' || status === statusValue);
            
            if (showBySearch && showByStatus) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }
    
    document.getElementById('searchInput').addEventListener('keyup', filterCategories);
    document.getElementById('statusFilter').addEventListener('change', filterCategories);
</script>
@endpush