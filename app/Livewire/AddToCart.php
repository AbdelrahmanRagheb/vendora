<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class AddToCart extends Component
{
    public $productId;
    public $productName;
    public $showNotification = false;
    public $notificationMessage = '';

    public function mount($productId)
    {
        $this->productId = $productId;
    }

    public function addToCart()
    {
        $product = Product::findOrFail($this->productId);
        
        $cart = session()->get('cart', []);
        
        if (isset($cart[$this->productId])) {
            $cart[$this->productId]['quantity']++;
            $this->notificationMessage = 'Quantity updated in cart!';
        } else {
            $cart[$this->productId] = [
                'name' => $product->name,
                'price' => $product->offer_price ?? $product->price,
                'quantity' => 1,
                'image' => $product->thumb_image,
                'vendor_id' => $product->vendor_id,
            ];
            $this->notificationMessage = '✓ ' . $product->name . ' added to cart!';
        }
        
        session()->put('cart', $cart);
        
        // Trigger notification
        $this->showNotification = true;
        $this->dispatch('cart-updated');
        
        // Auto-hide notification after 3 seconds
        $this->dispatch('show-toast', message: $this->notificationMessage, type: 'success');
    }

    public function render()
    {
        return view('livewire.add-to-cart');
    }
}
