<?php

namespace App\Http\Livewire\Supplier;

use App\Models\Supplier;
use Livewire\Component;

class Details extends Component
{
    public $supplier;

    public function mount($supplierId)
    {
        $this->supplier = Supplier::find($supplierId);
    }

    public function render()
    {
        $grossSales = $this->supplier->purchaseOrders()->sum('total_amount');
        $totalDiscounts = $this->supplier->purchaseOrders()->sum('total_amount_discount');

        return view('livewire.supplier.details', 
            compact(
                'grossSales',
                'totalDiscounts'
            )
        );
    }
}
