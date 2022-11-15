<?php

namespace App\Http\Livewire\PurchaseQuotationItems;

use App\Models\PurchaseOrder;
use App\Models\PurchaseQuotation;
use App\Models\PurchaseQuotationItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class PurchaseQuotationItemIndex extends Component
{
    use LivewireAlert;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $purchaseQuotationId;

    public $search;

    public $queryString = [
        'search' => ['except' => '']
    ];

    protected function getListeners()
    {
        return [
            'deletePurchaseQuotationItem'
        ];
    }

    protected function getPurchaseQuotation(): PurchaseQuotation
    {
        return PurchaseQuotation::find($this->purchaseQuotationId);
    }

    protected function getPurchaseQuotationItems()
    {
        $purchaseQuotationItems = PurchaseQuotationItem::where('purchase_quotation_id', $this->purchaseQuotationId)
            ->whereHas('item', function ($query) {
                $query->where('name', 'LIKE', '%' . $this->search . '%')->orderBy('name');
            });
        return $purchaseQuotationItems->paginate();
    }

    public function confirmDeletePurchaseQuotationItem(PurchaseQuotationItem $purchaseQuotationItem)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'text' => 'Delete Purchase Quotation Item?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePurchaseQuotationItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'data' => ['purchaseQuotationItemId' => $purchaseQuotationItem->id]
        ]);
    }

    public function deletePurchaseQuotationItem($data)
    {
        $purchaseQuotationItemId = Arr::get($data['data'], 'purchaseQuotationItemId');
        if ($purchaseQuotationItem = PurchaseQuotationItem::find($purchaseQuotationItemId)) {
            $purchaseQuotationItem->delete();

            return $this->alert('success', 'Deletion Successful', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The purchase quotation item has been deleted.'
            ]);
        }

        $this->alert('error', 'Unable to Delete', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The purchase quotation item doesn\'t exists.',
        ]);
    }

    public function mount($purchaseQuotationId)
    {
        $this->purchaseQuotationId = $purchaseQuotationId;
    }

    public function render()
    {
        $purchaseQuotation = $this->getPurchaseQuotation();
        $purchaseQuotationItems = $this->getPurchaseQuotationItems();
        return view('livewire.purchase-quotation-items.purchase-quotation-item-index', compact('purchaseQuotation', 'purchaseQuotationItems'));
    }
}
