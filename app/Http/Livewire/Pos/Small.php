<?php

namespace App\Http\Livewire\Pos;

use App\Enums\CartState;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Item;
use Livewire\Component;
use Livewire\WithPagination;

class Small extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ['', 'All']],
    ];

    public $customer;

    public $search;

    public $categories;

    public $selectedCategory = 'all';

    public $selectedCheckCategories = [];

    public $selectedItemsQuantities = [];

    public $vatableSales = 0;

    public $vatAmount = 0;

    public $totalAmount = 0;

    public $loadAmount = 15;

    public $totalItems;

    public function loadMore()
    {
        $this->loadAmount += 15;
    }

    public function mount()
    {
        $this->categories = Category::whereHas('items')->get();
        $this->totalItems = Item::count();
    }

    protected function getCart() {
        $cart = Cart::with(['cartItems.item'])
        ->when(!auth()->user()->isCashier(), function($query) {
            $query->where('user_id', auth()->user()->id);
        })->when(request()->cart_id, function($query) {
            $query->where('id', request()->cart_id);
        })->where('customer_id', null)
        ->where('state', CartState::DRAFT)
        ->first();
        
        if (!$cart) {
            $cart = new Cart();
            $cart->user()->associate(auth()->user())->save();
        }

        return $cart;
    }

    public function loadPosts()
    {
        $this->readyToLoad = true;
    }

    protected function computeTotal($cart)
    {
        $vatableSales = 0;
        $vatAmount = 0;

        if($cart->cartItems->isNotEmpty()) {
            foreach($cart->cartItems as $cartItem) {
                $vatableSales += $cartItem->quantity * $cartItem->item->price;
                $vatAmount = $vatableSales * 0.12;
            }
        }

        $this->vatableSales = $vatableSales;
        $this->vatAmount = $vatAmount;
        $this->totalAmount = $vatableSales + $vatAmount;
    }

    public function selectCategory($categoryId)
    {
        $this->selectedCategory = $categoryId;

        if($this->totalItems > 15) {
            $this->loadAmount = 15;
        }
    }

    public function updatedSelectedItemsQuantities()
    {
        foreach($this->selectedItemsQuantities as $cartItemId => $cartItemQuantity) {
            if(is_string($cartItemQuantity)) {
                $cartItem = CartItem::find($cartItemId);
                $cartItem->quantity = $cartItemQuantity;
                (empty($cartItemQuantity) || $cartItemQuantity < 0) && $cartItem->quantity = 1;
                $cartItem->save();
            }
        }
    }

    public function addToBasket($cartId, $itemId) {
        $cart = Cart::find($cartId);
        $item = Item::find($itemId);
        $cartItem = CartItem::where('cart_id', $cart->id)->where('item_id', $itemId)->first();

        $productAvailable = false;

        $cartItem && $cartItem->quantity++;

        if (!$cartItem) {
            $cartItem = new CartItem;
            $cartItem->item_id = $itemId;
            $cartItem->cart()->associate($cart)->item()->associate($item);
            $cartItem->price = $item->price;
            $cartItem->quantity = 1;
        }

        $cartItem->save();
    }

    public function increaseQuantity($cartItemId)
    {
        $cartItem = CartItem::find($cartItemId);
        $cartItem->quantity++;
        $cartItem->save();
    }

    public function decreaseQuantity($cartItemId)
    {
        $cartItem = CartItem::find($cartItemId);
        $cartItem->quantity--;
        $cartItem->save();
    }

    public function confirmDelete($cartItemId)
    {
        $this->dispatchBrowserEvent('swal:confirmDelete', ['cartItemId' => $cartItemId]);
    }

    public function removeBasketItem($cartItemId)
    {
        $cartItem = CartItem::find($cartItemId);
        $cartItem->delete();
        $refresh;
    }

    public function confirmClear($cartId)
    {
        $this->dispatchBrowserEvent('swal:confirmClear', ['cartId' => $cartId]);
    }

    public function clearAll($cartId)
    {
        $cart = Cart::find($cartId);
        foreach($cart->cartItems as $cartItem) {
            $cartItem->delete();
        }
    }

    public function checkout($cartId)
    {
        $cart = Cart::with('cartItems')->get();

        dd($cart);
        // return redirect()->route('small_pos.kitchen_monitor', ['basketItems' => $basketItems]);
    }

    public function save()
    {
        $basketItems = Item::all();

        return redirect()->route('small_pos.kitchen_monitor', compact('basketItems'));
    }

    public function render()
    {
        $cart = $this->getCart();

        $this->computeTotal($cart);

        $this->selectedItems = $cart->cartItems()->pluck('id')->toArray();

        $this->selectedItemsQuantities = $cart->cartItems()->pluck('quantity', 'id')->toArray();

        $itemQuery = Item::query();

        $itemQuery->when(!empty(trim($this->selectedCategory) && $this->selectedCategory != 'all'), function($query) {
            $query->orWhere('category_id', $this->selectedCategory);
        })->searchItems($this->search);

        $this->totalItems = $itemQuery->count();
        $items = $itemQuery->limit($this->loadAmount)->get();

        return view('livewire.pos.small', compact('cart', 'items') );
    }
}