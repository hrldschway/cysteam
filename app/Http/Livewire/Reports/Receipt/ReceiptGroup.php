<?php

namespace App\Http\Livewire\Reports\Receipt;

use App\Enums\CartState;
use App\Models\Cart;
use App\Models\Item;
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
                $receiptItems = $cart->receipts()->latest()->first()
                ->receiptItems()->whereHas('item', function ($query) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                })->paginate(15, ['*'], 'receipt_items_page');

                foreach ($receiptItems as $receiptItem) {
                    $this->receiptNumber = $receiptItem->receipt->reference_number;
                }
            } else {
                $receiptItems = [];
            }

            $carts = Cart::query()->whereIn('id', $this->selectedReceipts)->get();

            $this->cartIds = [];

            foreach ($carts as $cart) {
                $this->cartIds[] = $cart->id;
            }

            $selectedCarts = Cart::whereIn('id', $this->cartIds)->get();
            $receiptItemIds = [];

            foreach ($selectedCarts as $selectedCart) {
                $receipt = $selectedCart->receipts()->latest()->first();

                foreach ($receipt->receiptItems as $receiptItem) {
                    $receiptItemIds[] = $receiptItem->id;
                }
            }

            $items = Item::withWhereHas('receiptItems', fn ($query) =>
                        $query->whereIn('id', $receiptItemIds)
                    )->get();

            $receipts = [];
        } else {
            $items = [];
            $receiptItems = [];

            if (!empty($this->search)) {
                $carts = Cart::where(function ($query) {
                    $query->where('reference_number', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('dr_number', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('si_number', 'LIKE', '%' . $this->search . '%');
                })->where('state', '!=', CartState::DRAFT)->paginate(15, ['*'], 'carts_page');
            } else {
                $carts = [];
            }

            $receipts = Cart::query()->whereIn('id', $this->selectedReceipts)->where('state', '!=', CartState::DRAFT)->get();
        }

        return view('livewire.reports.receipt.receipt-group', compact('carts', 'items', 'receiptItems', 'receipts'));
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
        $this->cartId = 0;
    }

    public function receipt($cartId)
    {
        $this->cartId = $cartId;
        $this->page = 1;
    }

    public function closeReceipt()
    {
        $this->cartId = 0;
        $this->page = 1;
    }
}
