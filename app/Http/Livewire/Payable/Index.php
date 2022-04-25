<?php

namespace App\Http\Livewire\Payable;

use App\Enums\PayablePartnerType;
use App\Models\Payable;
use Livewire\WithPagination;
use Livewire\Component;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $partnerTypes = [];

    public $search;

    public $selectedPayable = 'All';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedSelectedPayable()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->partnerTypes = PayablePartnerType::getValues();
    }

    public function render()
    {
        $payables = Payable::searchPayables($this->search)
            ->whereHas('payableTransactions')
            ->when($this->selectedPayable != 'All', function ($query) {
                $query->where('partner_type', $this->selectedPayable);
            })->orderByDesc('balance')->paginate();
            
        return view('livewire.payable.index', compact('payables'));
    }
}
