<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class CartCounter extends Component
{
    public $cartCount = 0;

    public function mount()
    {
        $this->updateCartCount();
    }

    #[On('cart-updated')]
    public function updateCartCount()
    {
        $this->cartCount = count(session()->get('cart', []));
    }

    public function render()
    {
        return view('livewire.cart-counter');
    }
}
