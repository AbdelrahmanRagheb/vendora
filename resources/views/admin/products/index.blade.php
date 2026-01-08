@extends('admin.layouts.app')

@section('header')
    Manage Products
@endsection

@section('content')
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-3xl font-bold text-gray-900">All Products</h3>
                <p class="text-gray-600 mt-2">Review and approve product listings</p>
            </div>
            <div class="flex items-center space-x-2 bg-amber-100 text-amber-700 px-4 py-2 rounded-lg font-semibold">
                📦 Total: {{ count($products) }}
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <input type="text" placeholder="Search product..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500">
            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500">
                <option>All Status</option>
                <option>Approved</option>
                <option>Pending</option>
            </select>
        </div>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-amber-50 to-amber-100 border-b">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Product</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Vendor</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Category</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Price</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-amber-50 transition-colors">
                            <td class="px-6 py-4 font-bold text-gray-900">{{ $product->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $product->vendor->shop_name }}</td>
                            <td class="px-6 py-4"><span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">{{ $product->category->name }}</span></td>
                            <td class="px-6 py-4 font-bold text-lg text-green-600">${{ number_format($product->price, 2) }}</td>
                            <td class="px-6 py-4">
                                @if($product->is_approved)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800"><span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>Approved</span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800"><span class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></span>Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 space-x-2 flex items-center">
                                @if(!$product->is_approved)
                                    <form action="{{ route('admin.products.approve', $product->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium">✓ Approve</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.products.reject', $product->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg text-sm font-medium">↻ Unapprove</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium" onclick="return confirm('Delete this product?')">🗑️ Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center"><svg class="w-16 h-16 text-gray-300 mb-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg><p class="text-gray-500 font-medium">No products found</p></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
@endsection
