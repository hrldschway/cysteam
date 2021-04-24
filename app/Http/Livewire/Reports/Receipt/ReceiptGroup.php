<?php

namespace App\Http\Livewire\Reports\Receipt;

use App\Enums\CartState;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ReceiptGroup extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    
    public $search;
    public $page = 1;

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public  $selectedReceipts = [];

    public $summary = 0;
    public $cartIds = [];
    public $cartId;

    public function receiptGroupSummary()
    {
        $this->summary = 1;
        $this->page = 1;
    }

    public function render()
    {
        // $carts = Cart::whereDoesntHave('deliveries')->where('state', '!=', CartState::DRAFT)->paginate();

        if ($this->summary != 0) {
            $cart = Cart::find($this->cartId);
            
            if ($cart) {
                $cartItems = $cart->cartItems()->whereHas('item', function ($query) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                })->paginate();
            } else {
                $cartItems = [];
            }

            $carts = Cart::query()->whereIn('id', $this->selectedReceipts)->get();

            foreach ($carts as $cart) {
                $this->cartIds[] = $cart->id;
            }

            $items = DB::table('cart_items')
                    ->selectRaw('items.id, items.name, warehouses.name as warehouse, SUM(cart_items.quantity) as quantity')
                    ->leftJoin('items', 'items.id', '=', 'cart_items.item_id')
                    ->leftJoin('cart_item_inventory', 'cart_item_inventory.cart_item_id', '=', 'cart_items.id')
                    ->leftJoin('inventories', 'inventories.id', '=', 'cart_item_inventory.inventory_id')
                    ->leftJoin('warehouses', 'warehouses.id', '=', 'inventories.warehouse_id')
                    ->whereIn('cart_items.cart_id', $this->cartIds)
                    ->groupBy('items.id', 'items.name', 'warehouses.name')
                    ->get();
        } else {
            $items = [];
            $cartItems = [];

            $carts = Cart::where('state', '!=', CartState::DRAFT)->paginate();
        }
        
        return view('livewire.reports.receipt.receipt-group', compact('carts', 'items', 'cartItems'));
    }

    public function receipt($cartId)
    {
        $this->cartId = $cartId;
    }

    public function closeReceipt()
    {
        $this->cartId = 0;
    }
}
