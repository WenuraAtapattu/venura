<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;

class Navigation extends Component
{
    public $cartCount = 0;
    public $isAdmin = false;

    protected $listeners = ['cartUpdated' => 'updateCartCount'];

    public function mount()
    {
        $this->updateCartCount();
        $this->isAdmin = Auth::check() && Auth::user()->hasRole('admin');
    }

    public function updateCartCount()
    {
        $this->cartCount = Auth::check() ? Auth::user()->cartItems()->count() : 0;
    }

    public function render()
    {
        return view('livewire.navigation');
    }
}