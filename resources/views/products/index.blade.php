@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header with Stats -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Products</h1>
                <p class="text-sm text-gray-500 mt-1">Manage your dessert products</p>
            </div>
            <a href="{{ route('products.create') }}" class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-lg transition flex items-center space-x-2 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>Add Product</span>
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

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-4 shadow-sm">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow-sm p-4 text-center border border-gray-100 hover:shadow-md transition">
                <p class="text-2xl font-bold text-pink-600">{{ $products->total() }}</p>
                <p class="text-sm text-gray-500">Total Products</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 text-center border border-gray-100 hover:shadow-md transition">
                <p class="text-2xl font-bold text-green-600">
                    {{ $products->sum(function($p) { return $p->stock_quantity; }) }}
                </p>
                <p class="text-sm text-gray-500">Total Stock</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 text-center border border-gray-100 hover:shadow-md transition">
                <p class="text-2xl font-bold text-blue-600">
                    {{ $products->where('is_active', true)->count() }}
                </p>
                <p class="text-sm text-gray-500">Active Products</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 text-center border border-gray-100 hover:shadow-md transition">
                <p class="text-2xl font-bold text-yellow-600">
                    {{ $products->where('stock_quantity', '<=', 5)->where('stock_quantity', '>', 0)->count() }}
                </p>
                <p class="text-sm text-gray-500">Low Stock</p>
            </div>
        </div>

        <!-- Search and Filter Bar -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6 border border-gray-100">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <div class="relative">
                        <input type="text" 
                               placeholder="Search products..." 
                               id="searchInput"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 pl-10 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                        <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select id="categoryFilter" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
                        <option value="all">All Categories</option>
                        @php
                            $uniqueCategories = $products->pluck('category.name')->unique()->filter();
                        @endphp
                        @foreach($uniqueCategories as $categoryName)
                            <option value="{{ $categoryName }}">{{ $categoryName }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock Status</label>
                    <select id="stockFilter" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
                        <option value="all">All Stock</option>
                        <option value="low">Low Stock (≤5 items)</option>
                        <option value="out">Out of Stock (0)</option>
                        <option value="in">In Stock (>0)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Image</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Product Details</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Stock</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="productsTableBody">
                        @forelse($products as $product)
                        <tr class="hover:bg-pink-50 transition duration-150 product-row" 
                            data-name="{{ strtolower($product->name) }}"
                            data-category="{{ $product->category->name ?? '' }}"
                            data-stock="{{ $product->stock_quantity }}">
                            <td class="px-6 py-4">
                                @if($product->image)
                                    @if(filter_var($product->image, FILTER_VALIDATE_URL))
                                        <img src="{{ $product->image }}" 
                                             class="w-14 h-14 object-cover rounded-xl shadow-md"
                                             onerror="this.src='https://placehold.co/400x400?text=No+Image'">
                                    @else
                                        <img src="{{ Storage::url($product->image) }}" 
                                             class="w-14 h-14 object-cover rounded-xl shadow-md"
                                             onerror="this.src='https://placehold.co/400x400?text=No+Image'">
                                    @endif
                                @else
                                    <div class="w-14 h-14 bg-gradient-to-br from-pink-100 to-pink-200 rounded-xl flex items-center justify-center shadow-inner">
                                        <svg class="w-7 h-7 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900">{{ $product->name }}</div>
                                <div class="text-sm text-gray-500 truncate max-w-xs mt-1">{{ Str::limit($product->description, 60) }}</div>
                                <div class="text-xs text-gray-400 mt-1">ID: #{{ $product->id }}</div>
                              </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($product->sale_price && $product->sale_price < $product->price)
                                    <span class="text-sm line-through text-gray-400">₱{{ number_format($product->price, 2) }}</span>
                                    <br>
                                    <span class="font-bold text-green-600 text-lg">₱{{ number_format($product->sale_price, 2) }}</span>
                                    <span class="text-xs text-green-500 ml-1">Sale!</span>
                                @else
                                    <span class="font-bold text-gray-900 text-lg">₱{{ number_format($product->price, 2) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($product->stock_quantity <= 0)
                                    <span class="text-red-600 font-bold">Out of Stock</span>
                                @elseif($product->stock_quantity <= 5)
                                    <span class="text-yellow-600 font-semibold">{{ $product->stock_quantity }} left</span>
                                @else
                                    <span class="text-green-600 font-semibold">{{ $product->stock_quantity }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex flex-col items-center gap-1">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                    @if($product->is_featured)
                                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                            Featured
                                        </span>
                                    @endif
                                </div>
                              </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <!-- View Details Button -->
                                    <a href="{{ route('products.show', $product->slug) }}" 
                                       class="text-green-600 hover:text-green-800 transition transform hover:scale-110 inline-block"
                                       title="View Details">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    <!-- Edit Button -->
                                    <a href="{{ route('products.edit', $product) }}" 
                                       class="text-blue-600 hover:text-blue-800 transition transform hover:scale-110 inline-block"
                                       title="Edit Product">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    <!-- Delete Button -->
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-800 transition transform hover:scale-110 inline-block"
                                                onclick="return confirm('Delete {{ $product->name }}? This action cannot be undone.')"
                                                title="Delete Product">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                              </div>
                            </td>
                         </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                <p class="mt-4 text-gray-500">No products yet</p>
                                <a href="{{ route('products.create') }}" class="mt-4 inline-flex items-center text-pink-600 hover:text-pink-500">
                                    Add your first product
                                </a>
                              </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Pagination -->
        <div class="mt-6">
            {{ $products->links() }}
        </div>
        
    </div>
</div>
@endsection

@push('scripts')
<script>
    function filterProducts() {
        let searchValue = document.getElementById('searchInput').value.toLowerCase();
        let categoryValue = document.getElementById('categoryFilter').value;
        let stockValue = document.getElementById('stockFilter').value;
        
        let rows = document.querySelectorAll('.product-row');
        let visibleCount = 0;
        
        rows.forEach(row => {
            let name = row.getAttribute('data-name');
            let category = row.getAttribute('data-category');
            let stock = parseInt(row.getAttribute('data-stock'));
            
            let showBySearch = name.includes(searchValue);
            let showByCategory = (categoryValue === 'all' || category === categoryValue);
            let showByStock = true;
            
            if (stockValue === 'low') {
                showByStock = (stock <= 5 && stock > 0);
            } else if (stockValue === 'out') {
                showByStock = (stock === 0);
            } else if (stockValue === 'in') {
                showByStock = (stock > 0);
            } else {
                showByStock = true;
            }
            
            if (showBySearch && showByCategory && showByStock) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        // Show/hide no results message
        let noResultsMsg = document.getElementById('noResultsMessage');
        if (!noResultsMsg) {
            noResultsMsg = document.createElement('tr');
            noResultsMsg.id = 'noResultsMessage';
            noResultsMsg.innerHTML = '<td colspan="7" class="px-6 py-12 text-center text-gray-500">No products match your filters<\/td>';
            document.getElementById('productsTableBody').appendChild(noResultsMsg);
        }
        
        if (visibleCount === 0) {
            noResultsMsg.style.display = '';
        } else {
            noResultsMsg.style.display = 'none';
        }
    }
    
    document.getElementById('searchInput').addEventListener('keyup', filterProducts);
    document.getElementById('categoryFilter').addEventListener('change', filterProducts);
    document.getElementById('stockFilter').addEventListener('change', filterProducts);
</script>
@endpush