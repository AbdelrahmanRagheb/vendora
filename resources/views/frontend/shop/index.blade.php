<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shop - Vendora</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50">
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

                <!-- Navigation Links -->
                <div class="hidden sm:flex sm:items-center sm:space-x-8">
                    <a href="{{ route('shop.index') }}" class="text-indigo-600 px-3 py-2 text-sm font-medium">Shop</a>
                    <a href="#" class="text-gray-500 hover:text-gray-900 px-3 py-2 text-sm font-medium">Categories</a>
                    <a href="#" class="text-gray-500 hover:text-gray-900 px-3 py-2 text-sm font-medium">Deals</a>
                </div>

                <!-- Cart & Auth -->
                <div class="flex items-center space-x-4">
                    <livewire:cart-counter />
                    
                    <a href="{{ route('vendor.login') }}" class="text-sm font-medium text-gray-500 hover:text-gray-900">Seller</a>
                    <a href="{{ route('admin.login') }}" class="text-sm font-medium text-gray-500 hover:text-gray-900">Admin</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Shop Products</h1>
            
            <!-- Search & Sort -->
            <div class="flex space-x-4">
                <select class="rounded-md border-gray-300 py-2 pl-3 pr-10 text-base focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                    <option>Sort by Latest</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div class="bg-white rounded-lg shadow overflow-hidden group hover:shadow-lg transition-shadow duration-300">
                    <div class="h-48 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-400">Product Image</span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $product->name }}</h3>
                        <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $product->short_description }}</p>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xl font-bold text-indigo-600">${{ number_format($product->price, 2) }}</span>
                        </div>
                        
                        <livewire:add-to-cart :productId="$product->id" :key="'product-'.$product->id" />
                        
                        <a href="{{ route('product.show', $product->slug) }}" class="block mt-3 text-sm text-indigo-600 hover:text-indigo-800">
                            View Details →
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <h3 class="text-lg font-medium text-gray-900">No products found</h3>
                    <p class="mt-2 text-gray-500">Check back later for new arrivals!</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </div>
    
    <x-toast />
    @livewireScripts
</body>
</html>
