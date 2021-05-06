<?php

namespace App\Http\Livewire\Adjustments;

use App\Models\Cart;
use App\Models\Customer;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Livewire\Component;

class Form extends Component
{
    public $selectedTransactionType = null;
    public $transactionType;
    public $selectedPartnerType = null;
    public $partnerType;
    // public $transactions = [];

    public function updatedSelectedTransactionType($value)
    {
        $this->transactionType = $value;
    }

    public function updatedSelectedPartnerType($value)
    {
        $this->partnerType = $value;
    }

    public function render()
    {
        $transactionTypes = collect(['Cart', 'Purchase Order']);

        $partnerTypes = collect(['Customer', 'Supplier']);

        if ($this->transactionType == 'Cart') {
            $transactions = Cart::all();
        } elseif ($this->transactionType == 'Purchase Order') {
            $transactions = PurchaseOrder::all();
        } else {
            $transactions = [];
        }

        if ($this->partnerType == 'Customer') {
            $partners = Customer::all();
        } elseif ($this->partnerType == 'Supplier') {
            $partners = Supplier::all();
        } else {
            $partners = [];
        }
        
        return view('livewire.adjustments.form', compact('transactionTypes', 'transactions', 'partnerTypes', 'partners'));
    }
}
