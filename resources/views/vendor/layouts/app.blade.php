<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Vendor Dashboard - Vendora</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen flex flex-col">
        <!-- Navbar -->
        <nav class="bg-indigo-600 text-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ url('/') }}" class="flex items-center space-x-2 mr-6">
                            <div class="bg-white rounded-lg p-2">
                                <svg class="w-6 h-6 text-indigo-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M3 3h18v2H3V3zm0 4h18v2H3V7zm0 4h18v2H3v-2zm0 4h12v2H3v-2zm0 4h12v2H3v-2z"/>
                                    <circle cx="19" cy="17" r="3" fill="currentColor"/>
                                </svg>
                            </div>
                            <span class="text-xl font-bold">Vendora</span>
                        </a>
                        <div class="hidden space-x-4 sm:-my-px sm:ml-10 sm:flex">
                            <a href="{{ route('vendor.dashboard') }}" class="text-indigo-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition">Dashboard</a>
                            <a href="{{ route('vendor.products.index') }}" class="text-indigo-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition">My Products</a>
                            <a href="{{ route('vendor.orders.index') }}" class="text-indigo-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition">Orders</a>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                         <span class="text-sm sm:text-base">My Shop</span>
                         <form method="POST" action="{{ route('vendor.logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-indigo-700 hover:bg-indigo-800 px-3 py-2 rounded-md text-sm font-medium transition">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Heading -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-4 sm:py-6 px-4 sm:px-6 lg:px-8">
                <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                    @yield('header')
                </h2>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 max-w-7xl w-full mx-auto py-4 sm:py-6 px-4 sm:px-6 lg:px-8">
            @yield('content')
        </main>
    </div>
    
    <x-toast />
</body>
</html>
