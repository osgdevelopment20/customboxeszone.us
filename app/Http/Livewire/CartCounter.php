<?php

namespace App\Http\Livewire;

use App\Services\CartService;
use Livewire\Component;

/**
 * Header cart link with a live item count.
 */
class CartCounter extends Component
{
    protected $listeners = ['cartUpdated' => '$refresh'];

    /** 'site' renders the redesigned header markup; 'legacy' the old one (removed once every page is migrated). */
    public $design = 'legacy';

    public function mount($design = 'legacy')
    {
        $this->design = $design;
    }

    public function render(CartService $cart)
    {
        return view($this->design === 'site' ? 'livewire.site.cart-counter' : 'livewire.cart-counter', [
            'count' => $cart->count(),
            'totalQuantity' => $cart->totalQuantity(),
        ]);
    }
}
