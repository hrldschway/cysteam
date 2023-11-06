<?php

namespace App\Http\Livewire\PurchaseQuotations;

use App\Models\PurchaseQuotation;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deletePurchaseQuotation'
        ];
    }

    public function delete(PurchaseQuotation $purchaseQuotation)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Purchase Quotation',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePurchaseQuotation',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['purchaseQuotation' => $purchaseQuotation->id]
        ]);
    }

    public function deletePurchaseQuotation($data)
    {
        if ($purchaseQuotation = PurchaseQuotation::find(Arr::get($data, 'data.purchaseQuotation'))) {
            $purchaseQuotation->delete();

            foreach ($purchaseQuotation->purchaseQuotationItems as $purchaseQuotationItem) {
                $purchaseQuotationItem->delete();
            }

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The purchase quotation has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $purchaseQuotations = PurchaseQuotation::searchPurchaseQuotations($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.purchase-quotations.index', 
            compact('purchaseQuotations'));
    }
}
