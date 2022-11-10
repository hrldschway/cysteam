<?php

namespace App\Http\Livewire\PurchaseQuotations;

use App\Models\PurchaseQuotation;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class PurchaseQuotationIndex extends Component
{
    use LivewireAlert;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    protected function getPurchaseQuotations()
    {
        $purchaseQuotations = PurchaseQuotation::with('supplier');
        if ($this->search) {
            $purchaseQuotations = $purchaseQuotations->whereHas('supplier', function ($query) {
                $query->where('name', $this->search);
            });
        }
        return $purchaseQuotations->paginate();
    }

    protected function getListeners()
    {
        return [
            'deletePurchaseQuotation'
        ];
    }

    public function confirmDeletePurchaseQuotation(PurchaseQuotation $purchaseQuotation)
    {
        $this->alert('warning', 'Delete Purchase Quotation?', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'text' => 'This will also delete the purchase quotation items. Continue?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePurchaseQuotation',
            'showCancelButton' => true,
            'onDismissed' => '',
            'data' => ['purchaseQuotationId' => $purchaseQuotation->id]
        ]);
    }

    public function deletePurchaseQuotation($data)
    {
        $purchaseQuotationId = Arr::get($data['data'], 'purchaseQuotationId');
        if ($purchaseQuotation = PurchaseQuotation::find($purchaseQuotationId)) {
            foreach ($purchaseQuotation->purchaseQuotationItems as $purchaseQuotationItem) {
                $purchaseQuotationItem->delete();
            }
            $purchaseQuotation->delete();

            return $this->alert('success', 'Deletion Successful', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The purchase quotation has been deleted.'
            ]);
        }

        $this->alert('error', 'Unable to Delete', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The purchase quotation doesn\'t exists.',
        ]);
    }

    public function render()
    {
        $purchaseQuotations = $this->getPurchaseQuotations();
        return view('livewire.purchase-quotations.purchase-quotation-index', compact('purchaseQuotations'));
    }
}
