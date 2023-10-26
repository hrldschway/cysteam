<?php

namespace App\Http\Livewire\PurchaseQuotations\PurchaseQuotationItems;

use App\Models\PurchaseQuotation;
use App\Models\PurchaseQuotationItem;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $purchaseQuotation;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deletePurchaseQuotationItem'
        ];
    }

    public function mount($purchaseQuotationId)
    {
        $this->purchaseQuotation = PurchaseQuotation::find($purchaseQuotationId);
    }

    public function render()
    {
        $purchaseQuotationItems = PurchaseQuotationItem::searchPurchaseQuotationItems($this->search)
            ->where('purchase_quotation_id', $this->purchaseQuotation->id)
            ->orderByDesc('id')
            ->paginate();

        return view('livewire.purchase-quotations.purchase-quotation-items.index', 
            compact('purchaseQuotationItems'));
    }
}
