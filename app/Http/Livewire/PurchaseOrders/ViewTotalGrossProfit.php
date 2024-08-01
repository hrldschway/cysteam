<?php

namespace App\Http\Livewire\PurchaseOrders;

use LivewireUI\Modal\ModalComponent;

class ViewTotalGrossProfit extends ModalComponent
{
    public $updatedTotalGrossSales;
    public $term;

    public function mount($updatedTotalGrossSales, $term)
    {
        $this->updatedTotalGrossSales = $updatedTotalGrossSales;
        $this->term = $term;
    }

    public function render()
    {
        return view('livewire.purchase-orders.view-total-gross-profit');
    }
}
