<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vendora - Your One-Stop Marketplace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <a href="{{ url('/') }}" class="flex items-center space-x-2">
                            <div class="bg-indigo-600 rounded-lg p-2">
                                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M3 3h18v2H3V3zm0 4h18v2H3V7zm0 4h18v2H3v-2zm0 4h12v2H3v-2zm0 4h12v2H3v-2z"/>
                                    <circle cx="19" cy="17" r="3" fill="currentColor"/>
                                </svg>
                            </div>
                            <span class="text-2xl font-bold text-indigo-600">Vendora</span>
                        </a>
                    </div>
                    
                    <!-- Search -->
                    <div class="flex-1 flex items-center justify-center px-2 lg:ml-6 lg:justify-end">
                        <div class="max-w-lg w-full lg:max-w-xs">
                            <label for="search" class="sr-only">Search</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input id="search" name="search" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="Search for products..." type="search">
                            </div>
                        </div>
                    </div>

                    <!-- Right Navigation -->
                    <div class="flex items-center space-x-4 ml-4">
                        <a href="{{ route('shop.index') }}" class="text-gray-500 hover:text-gray-900 px-3 py-2 text-sm font-medium">Shop</a>
                        
                        <div class="flex items-center space-x-4">
                            <livewire:cart-counter />
                            
                            @if (Route::has('customer.login'))
                                @auth
                                    <div class="relative group">
                                        <button class="px-4 py-2 text-sm font-medium bg-indigo-700 hover:bg-indigo-800 rounded-md transition flex items-center space-x-1">
                                            <span>{{ auth()->user()->name }}</span>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </button>
                                        <div class="hidden group-hover:block absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10">
                                            <form method="POST" action="{{ route('customer.logout') }}">
                                                @csrf
                                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign out</button>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <a href="{{ route('customer.login') }}" class="px-3 py-2 text-sm font-medium hover:text-indigo-200 transition">Sign In</a>
                                    <a href="{{ route('customer.register') }}" class="px-4 py-2 text-sm font-medium bg-white text-indigo-600 hover:bg-gray-100 rounded-md transition">Sign Up</a>
                                    <span class="text-indigo-300">|</span>
                                    <a href="{{ route('vendor.login') }}" class="px-3 py-2 text-sm font-medium hover:text-indigo-200 transition">Seller</a>
                                    <a href="{{ route('admin.login') }}" class="px-3 py-2 text-sm font-medium hover:text-indigo-200 transition">Admin</a>
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </nav>

    <x-toast />

        <!-- Hero Section -->
        <div class="relative bg-white overflow-hidden">
            <div class="max-w-7xl mx-auto">
                <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
                    <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                        <div class="sm:text-center lg:text-left">
                            <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                                <span class="block xl:inline">Everything you need</span>
                                <span class="block text-indigo-600 xl:inline">in one marketplace</span>
                            </h1>
                            <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                                Discover thousands of products from verified sellers. Electronics, fashion, home goods, and more.
                            </p>
                            <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                                <div class="rounded-md shadow">
                                    <a href="{{ route('shop.index') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg md:px-10">
                                        Start Shopping
                                    </a>
                                </div>
                                <div class="mt-3 sm:mt-0 sm:ml-3">
                                    <a href="{{ route('vendor.login') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 md:py-4 md:text-lg md:px-10">
                                        Become a Seller
                                    </a>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>
            </div>
            <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
                <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full" src="https://images.unsplash.com/photo-1557821552-17105176677c?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=1350&q=80" alt="Marketplace">
            </div>
        </div>

        <!-- Featured Section (Placeholder) -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 mb-6">Featured Collections</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div class="relative rounded-lg shadow-lg overflow-hidden group">
                    <img class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500" src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80" alt="Tech">
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                        <span class="text-white text-2xl font-bold">Electronics</span>
                    </div>
                </div>
                <!-- Card 2 -->
                <div class="relative rounded-lg shadow-lg overflow-hidden group">
                    <img class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500" src="https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=800&q=80" alt="Fashion">
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                        <span class="text-white text-2xl font-bold">Fashion</span>
                    </div>
                </div>
                <!-- Card 3 -->
                <div class="relative rounded-lg shadow-lg overflow-hidden group">
                    <img class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500" src="https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=800&q=80" alt="Home">
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                        <span class="text-white text-2xl font-bold">Home</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <p>&copy; {{ date('Y') }} Vendora. All rights reserved.</p>
            </div>
        </footer>
    </div>
</body>
</html>
