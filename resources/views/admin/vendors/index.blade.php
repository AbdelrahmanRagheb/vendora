@extends('admin.layouts.app')

@section('header')
    Manage Vendors
@endsection

@section('content')
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-3xl font-bold text-gray-900">All Vendors</h3>
                <p class="text-gray-600 mt-2">Manage and approve vendor accounts</p>
            </div>
            <div class="flex items-center space-x-2 bg-purple-100 text-purple-700 px-4 py-2 rounded-lg font-semibold">
                🏪 Total: {{ count($vendors) }}
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <input type="text" placeholder="Search shop..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                <option>All Status</option>
                <option>Active</option>
                <option>Inactive</option>
            </select>
        </div>
    </div>

    <!-- Vendors Table -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-purple-50 to-purple-100 border-b">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Shop Name</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Products</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($vendors as $vendor)
                        <tr class="hover:bg-purple-50 transition-colors">
                            <td class="px-6 py-4 font-bold text-gray-900">{{ $vendor->shop_name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $vendor->email }}</td>
                            <td class="px-6 py-4"><span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-indigo-100 text-indigo-800">📦 {{ $vendor->products_count ?? 0 }}</span></td>
                            <td class="px-6 py-4">
                                @if($vendor->status)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800"><span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>Active</span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800"><span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 space-x-2 flex items-center">
                                <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium">View</a>
                                @if(!$vendor->status)
                                    <form action="{{ route('admin.vendors.approve', $vendor->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium">✓ Approve</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.vendors.reject', $vendor->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium">✕ Deactivate</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center"><svg class="w-16 h-16 text-gray-300 mb-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"></path></svg><p class="text-gray-500 font-medium">No vendors found</p></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $vendors->links() }}
    </div>
@endsection
