<?php

namespace App\Http\Livewire\PurchaseQuotations;

use App\Models\PurchaseQuotation;
use App\Models\Supplier;
use Livewire\Component;

class PurchaseQuotationForm extends Component
{
    public $purchaseQuotationId, $suppliersRoute;

    public $selectedSupplier, $selectedSupplierText;

    protected function rules()
    {
        return [
            'selectedSupplier' => ['required', 'exists:suppliers,id']
        ];
    }

    protected function getPurchaseQuotation(): PurchaseQuotation
    {
        return PurchaseQuotation::firstOrNew([
            'id' => $this->purchaseQuotationId
        ]);
    }

    public function save()
    {
        $this->validate();

        $purchaseQuotation = $this->getPurchaseQuotation();
        $purchaseQuotation->supplier_id = $this->selectedSupplier;
        $purchaseQuotation->save();

        if ($this->purchaseQuotationId) {
            $sessionMessage = 'The purchase quotation has been updated.';
        } else {
            $sessionMessage = 'The purchase quotation has been created.';
        }
        session()->flash('status', $sessionMessage);
        return redirect()->route('purchaseQuotations.index');
    }

    public function mount($purchaseQuotationId = null)
    {
        $this->purchaseQuotationId = $purchaseQuotationId;
        $this->suppliersRoute = route('purchaseQuotations.suppliers');
        if ($purchaseQuotation = PurchaseQuotation::find($this->purchaseQuotationId)) {
            $this->selectedSupplier = $purchaseQuotation->supplier_id;
            $this->selectedSupplierText = Supplier::select('name')->where('id', $this->selectedSupplier)
                ->pluck('name')->first();
        }
    }

    public function render()
    {
        return view('livewire.purchase-quotations.purchase-quotation-form');
    }
}
