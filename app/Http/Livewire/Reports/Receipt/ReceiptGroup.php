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
    public $receiptNumber;

    public function updatingSearch()
    {
        $this->resetPage();
    }


    public function render()
    {
        if ($this->summary != 0) {
            $cart = Cart::find($this->cartId);

            if ($cart) {
                $cartItems = $cart->cartItems()->whereHas('item', function ($query) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                })->paginate(15, ['*'], 'cart_items_page');
                foreach ($cartItems as $cartItem) {
                    $this->receiptNumber = $cartItem->cart->reference_number;
                }
            } else {
                $cartItems = [];
            }

            $carts = Cart::query()->whereIn('id', $this->selectedReceipts)->get();

            $this->cartIds = [];

            foreach ($carts as $cart) {
                $this->cartIds[] = $cart->id;
            }

            $items = DB::table('cart_items')
                    ->selectRaw('items.id, items.name, warehouses.name as warehouse, sum(cart_item_inventory.quantity) as quantity')
                    ->leftJoin('items', 'items.id', '=', 'cart_items.item_id')
                    ->leftJoin('cart_item_inventory', 'cart_item_inventory.cart_item_id', '=', 'cart_items.id')
                    ->leftJoin('inventories', 'inventories.id', '=', 'cart_item_inventory.inventory_id')
                    ->leftJoin('warehouses', 'warehouses.id', '=', 'inventories.warehouse_id')
                    ->whereIn('cart_items.cart_id', $this->cartIds)
                    ->groupBy('items.id', 'items.name', 'warehouses.name')
                    ->orderBy('items.name')
                    ->get();

            $receipts = [];
        } else {
            $items = [];
            $cartItems = [];

            if (!empty($this->search)) {
                $carts = Cart::where(function ($query) {
                    $query->where('reference_number', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('dr_number', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('si_number', 'LIKE', '%' . $this->search . '%');
                })->where('state', '!=', CartState::DRAFT)->paginate(15, ['*'], 'carts_page');
            } else {
                $carts = [];
            }

            $receipts = Cart::query()->whereIn('id', $this->selectedReceipts)->where('state', '!=', CartState::DRAFT)->paginate(15, ['*'], 'receipts_page');
        }

        return view('livewire.reports.receipt.receipt-group', compact('carts', 'items', 'cartItems', 'receipts'));
    }

    public function receiptGroupSummary()
    {
        $this->summary = 1;
        $this->page = 1;
        $this->search = '';
    }

    public function return()
    {
        $this->summary = 0;
        $this->page = 1;
        $this->search = '';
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
