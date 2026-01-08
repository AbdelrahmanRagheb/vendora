<div>
    @if(count($cartItems) > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($cartItems as $id => $item)
                        <tr wire:key="cart-item-{{ $id }}" class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">{{ $item['name'] }}</td>
                            <td class="px-6 py-4">${{ number_format($item['price'], 2) }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <button 
                                        wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] - 1 }})"
                                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-2 py-1 rounded transition"
                                        wire:loading.attr="disabled"
                                    >
                                        -
                                    </button>
                                    <span class="w-12 text-center font-semibold">{{ $item['quantity'] }}</span>
                                    <button 
                                        wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] + 1 }})"
                                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-2 py-1 rounded transition"
                                        wire:loading.attr="disabled"
                                    >
                                        +
                                    </button>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-semibold">${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                            <td class="px-6 py-4">
                                <button 
                                    wire:click="removeItem({{ $id }})"
                                    class="text-red-600 hover:text-red-800 font-medium transition"
                                    wire:loading.attr="disabled"
                                    wire:confirm="Are you sure you want to remove this item?"
                                >
                                    Remove
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="bg-gray-50 px-6 py-4">
                <div class="flex justify-between items-center">
                    <span class="text-xl font-bold">Total:</span>
                    <span class="text-2xl font-bold text-indigo-600">${{ number_format($total, 2) }}</span>
                </div>
                <div class="mt-4 flex justify-end space-x-4">
                    <a href="{{ route('shop.index') }}" class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        Continue Shopping
                    </a>
                    <button class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        Proceed to Checkout
                    </button>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            <p class="text-gray-500 text-lg mb-4">Your cart is empty</p>
            <a href="{{ route('shop.index') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                Start Shopping
            </a>
        </div>
    @endif
</div>
