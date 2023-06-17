<?php

namespace App\Http\Livewire\PayableVouchers;

use App\Models\PayableVoucher;
use Livewire\Component;

class Details extends Component
{
    public $payableVoucher;

    public function mount($payableVoucherId)
    {
        $this->payableVoucher = PayableVoucher::find($payableVoucherId);
    }

    public function render()
    {
        return view('livewire.payable-vouchers.details');
    }
}
