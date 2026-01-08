<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} - Vendora</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center space-x-2">
                        <div class="bg-indigo-600 rounded-lg p-2">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M3 3h18v2H3V3zm0 4h18v2H3V7zm0 4h18v2H3v-2zm0 4h12v2H3v-2zm0 4h12v2H3v-2z"/>
                                <circle cx="19" cy="17" r="3" fill="currentColor"/>
                            </svg>
                        </div>
                        <span class="text-2xl font-bold text-indigo-600">Vendora</span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('shop.index') }}" class="text-gray-700 hover:text-indigo-600 font-medium">Shop</a>
                    <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-indigo-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        @php
                            $cartCount = count(session()->get('cart', []));
                        @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <x-toast />

    <!-- Product Detail -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <!-- Product Image -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="aspect-square bg-gray-200 rounded-lg flex items-center justify-center">
                    <span class="text-gray-400 text-lg">Product Image</span>
                </div>
            </div>

            <!-- Product Info -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
                
                <div class="mb-4">
                    <span class="text-sm text-gray-600">Category: </span>
                    <span class="text-sm font-semibold text-indigo-600">{{ $product->category->name }}</span>
                </div>

                <div class="mb-6">
                    <span class="text-sm text-gray-600">Sold by: </span>
                    <span class="text-sm font-semibold">{{ $product->vendor->shop_name }}</span>
                </div>

                <div class="mb-6">
                    <span class="text-4xl font-bold text-indigo-600">${{ number_format($product->price, 2) }}</span>
                    @if($product->offer_price)
                        <span class="text-2xl text-gray-400 line-through ml-2">${{ number_format($product->offer_price, 2) }}</span>
                    @endif
                </div>

                <p class="text-gray-700 mb-6">{{ $product->short_description }}</p>

                <div class="mb-6">
                    <span class="text-sm text-gray-600">Stock: </span>
                    <span class="text-sm font-semibold {{ $product->qty > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $product->qty > 0 ? $product->qty . ' available' : 'Out of stock' }}
                    </span>
                </div>

                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-6">
                    @csrf
                    <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-lg hover:bg-indigo-700 font-semibold text-lg transition" {{ $product->qty == 0 ? 'disabled' : '' }}>
                        {{ $product->qty > 0 ? 'Add to Cart' : 'Out of Stock' }}
                    </button>
                </form>

                <div class="border-t pt-6">
                    <h3 class="text-lg font-semibold mb-3">Product Description</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $product->long_description }}</p>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
            <h2 class="text-2xl font-bold mb-6">Customer Reviews</h2>
            @forelse($product->reviews as $review)
                <div class="border-b pb-4 mb-4">
                    <div class="flex items-center mb-2">
                        <span class="font-semibold">{{ $review->user->name }}</span>
                        <span class="ml-4 text-yellow-500">
                            @for($i = 0; $i < $review->rating; $i++)★@endfor
                        </span>
                    </div>
                    <p class="text-gray-700">{{ $review->review }}</p>
                </div>
            @empty
                <p class="text-gray-500">No reviews yet. Be the first to review!</p>
            @endforelse
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
            <div>
                <h2 class="text-2xl font-bold mb-6">Related Products</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $relatedProduct)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                            <div class="h-48 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400">Image</span>
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 mb-2">{{ $relatedProduct->name }}</h3>
                                <p class="text-indigo-600 font-bold">${{ number_format($relatedProduct->price, 2) }}</p>
                                <a href="{{ route('product.show', $relatedProduct->slug) }}" class="block mt-2 text-sm text-indigo-600 hover:text-indigo-800">
                                    View Details →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</body>
</html>
