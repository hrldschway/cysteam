<?php

namespace App\Http\Livewire\Supplier\SalesByItem;

use App\Models\Item;
use App\Models\ReceiptItem;
use App\Traits\CustomWithPagination;
use Illuminate\Http\Request;
use Livewire\Component;

class Details extends Component
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $item;
    public $start;
    public $end;

    public function mount(Request $request, $itemId)
    {
        $this->item = Item::find($itemId);
        $this->start = $request->start;
        $this->end = $request->end;
    }

    public function fetchData()
    {
        $receiptItems = ReceiptItem::with('item', 'receipt', 'receipt.customer')
            ->select('receipt_items.*')
            ->join('receipts', 'receipts.id', '=', 'receipt_items.receipt_id')
            ->join('customers', 'customers.id', '=', 'receipts.customer_id')
            ->where('receipt_items.item_id', $this->item->id)
            ->where(function ($query) {
                $query->where('receipts.reference_number', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('customers.name', 'LIKE', '%' . $this->search . '%');
            })->when($this->start && $this->end, function ($query) {
                $query->whereBetween('receipts.receipt_date', [$this->start, $this->end]);
            })->whereHas('receipt', function ($query) {
                $query->where('is_first_receipt', true);
            })->orderByDesc('receipts.id')->paginate();

        return $receiptItems;
    }

    public function render()
    {
        $receiptItems = $this->fetchData();

        return view('livewire.supplier.sales-by-item.details', 
            compact('receiptItems'));
    }
}
