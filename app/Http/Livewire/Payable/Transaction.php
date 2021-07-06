<?php

namespace App\Http\Livewire\Payable;

use App\Models\Payable;
use App\Models\PayableTransaction;
use Livewire\Component;
use Livewire\WithPagination;

class Transaction extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $payableId;

    public $disbursement = 1000;

    public $selectedFilter = 'All';

    protected $queryString = [
        'selectedFilter' => ['except' => ''],
    ];

    public function mount($payableId)
    {
        $this->payableId = $payableId;
    }

    public function render()
    {   
        $payable = Payable::find($this->payableId);

        $payableTransactions = $payable->payableTransactions()->orderByDesc('created_at')->get();

        return view('livewire.payable.transaction', compact('payable', 'payableTransactions'));
    }
}
