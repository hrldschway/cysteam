<?php

namespace App\Http\Livewire\PurchaseQuotations;

use App\Models\PurchaseQuotation;
use Livewire\Component;

class PurchaseQuotationIndex extends Component
{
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

    public function render()
    {
        $purchaseQuotations = $this->getPurchaseQuotations();
        return view('livewire.purchase-quotations.purchase-quotation-index', compact('purchaseQuotations'));
    }
}
