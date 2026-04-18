<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Artisan Sweets') }}</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased bg-gradient-to-r from-pink-100 to-purple-100">
    <div class="relative flex items-top justify-center min-h-screen sm:items-center sm:pt-0">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-center pt-8 sm:justify-start sm:pt-0">
                <h1 class="text-5xl font-bold text-pink-600">🍰 Artisan Sweets</h1>
            </div>

            <div class="mt-8 bg-white overflow-hidden shadow sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold text-gray-800">Handmade Desserts</h2>
                <p class="text-gray-600 mt-2">Delicious cakes, pastries, cookies, and more made with love.</p>
                
                @if (Route::has('login'))
                    <div class="mt-6 flex gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                                Register
                            </a>
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>