<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'Artisan Sweets') }} - @yield('title')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-8">
                        <!-- Logo -->
                        <a href="{{ route('dashboard') }}" class="text-xl font-bold text-pink-600">
                            🍰 Artisan Sweets
                        </a>
                        
                        <!-- Navigation Links -->
                        <div class="hidden md:flex items-center space-x-4">
                            <!-- All users can see Dashboard -->
                            <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-pink-600 px-3 py-2">Dashboard</a>
                            
                            <!-- Admin & Staff only -->
                            @if(auth()->user()->role == 'admin' || auth()->user()->role == 'staff')
                                <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-pink-600 px-3 py-2">Products</a>
                                <a href="{{ route('categories.index') }}" class="text-gray-700 hover:text-pink-600 px-3 py-2">Categories</a>
                                <a href="{{ route('orders.index') }}" class="text-gray-700 hover:text-pink-600 px-3 py-2">Orders</a>
                                <a href="{{ route('reports.index') }}" class="text-gray-700 hover:text-pink-600 px-3 py-2">Reports</a>
                            @endif
                            
                            <!-- Customer only -->
                            @if(auth()->user()->role == 'customer')
                                <a href="{{ route('shop.index') }}" class="text-gray-700 hover:text-pink-600 px-3 py-2">Shop</a>
                                <a href="{{ route('cart.index') }}" class="text-gray-700 hover:text-pink-600 px-3 py-2">Cart</a>
                                <a href="{{ route('my-orders') }}" class="text-gray-700 hover:text-pink-600 px-3 py-2">My Orders</a>
                            @endif
                        </div>
                    </div>
                    
                    <!-- User Menu -->
                    <div class="flex items-center space-x-4">
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 text-sm font-medium text-gray-700 hover:text-gray-900">
                                <span>{{ Auth::user()->name }}</span>
                                <span class="text-xs px-2 py-1 rounded-full 
                                    @if(Auth::user()->role == 'admin') bg-pink-100 text-pink-700
                                    @elseif(Auth::user()->role == 'staff') bg-blue-100 text-blue-700
                                    @else bg-green-100 text-green-700 @endif">
                                    {{ ucfirst(Auth::user()->role) }}
                                </span>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                                <div class="py-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Page Content -->
        <main class="py-6">
            @yield('content')
        </main>
    </div>
    
    @stack('scripts')
</body>
</html>