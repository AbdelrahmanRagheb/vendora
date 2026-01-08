<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Dashboard - Vendora</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Sidebar -->
        <aside class="w-full lg:w-72 bg-gradient-to-b from-indigo-600 to-indigo-800 text-white min-h-screen shadow-2xl sticky top-0 z-40">
            <!-- Logo Section -->
            <div class="p-6 border-b border-indigo-500/50">
                <a href="{{ url('/') }}" class="flex items-center space-x-3 group">
                    <div class="bg-white rounded-xl p-2 shadow-lg group-hover:shadow-xl transition-shadow">
                        <svg class="w-8 h-8 text-indigo-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 3h18v2H3V3zm0 4h18v2H3V7zm0 4h18v2H3v-2zm0 4h12v2H3v-2zm0 4h12v2H3v-2z"/>
                            <circle cx="19" cy="17" r="3" fill="currentColor"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-xl font-bold tracking-wider block">Vendora</span>
                        <span class="text-indigo-200 text-xs font-medium">Admin Panel</span>
                    </div>
                </a>
            </div>

            <!-- Navigation Section -->
            <nav class="mt-8 px-4 space-y-2 flex-1 overflow-y-auto">
                <p class="text-indigo-200 text-xs font-semibold uppercase tracking-wider px-4 mb-4">Main Menu</p>
                
                <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 border-l-4 border-white shadow-lg' : 'hover:bg-white/10' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="font-medium">Dashboard</span>
                </a>

                <a href="{{ route('admin.vendors.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.vendors.*') ? 'bg-white/20 border-l-4 border-white shadow-lg' : 'hover:bg-white/10' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <span class="font-medium">Vendors</span>
                </a>

                <a href="{{ route('admin.products.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.products.*') ? 'bg-white/20 border-l-4 border-white shadow-lg' : 'hover:bg-white/10' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    <span class="font-medium">Products</span>
                </a>

                <a href="{{ route('admin.orders.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.orders.*') ? 'bg-white/20 border-l-4 border-white shadow-lg' : 'hover:bg-white/10' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <span class="font-medium">Orders</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="group flex items-center px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.categories.*') ? 'bg-white/20 border-l-4 border-white shadow-lg' : 'hover:bg-white/10' }}">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    <span class="font-medium">Categories</span>
                </a>
            </nav>
            
            <!-- Logout Button -->
            <div class="px-4 pb-6 border-t border-indigo-500/50 pt-4">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-red-500 hover:bg-red-600 transition-all duration-300 flex items-center justify-center font-medium shadow-lg hover:shadow-xl transform hover:scale-105">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white border-b border-gray-200 shadow-sm">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center py-6 px-4 sm:px-8 gap-3 sm:gap-0">
                    <div>
                        <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                            @yield('header')
                        </h2>
                        <p class="text-gray-500 text-sm mt-1">Manage your platform efficiently</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-700 font-medium text-sm">👤 Admin User</span>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-4 sm:p-8">
                @yield('content')
            </main>
        </div>
    </div>
    
    <x-toast />
    @livewireScripts
</body>
</html>
