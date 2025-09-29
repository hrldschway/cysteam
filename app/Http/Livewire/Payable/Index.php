<?php

namespace App\Http\Livewire\Payable;

use App\Enums\PayablePartnerType;
use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Models\Disbursement;
use Livewire\WithPagination;
use Livewire\Component;
use Illuminate\Support\Str;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';
    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'selectedPayable' => ['except' => 'All'],
        'selectedPartner' => ['except' => 'All']
    ];

    public $search;
    public $selectedPayable = 'All';
    public $selectedPartner = 'All';
    public $selectedPartnerId, $selectedPartnerType;
    public $partnerTypes = [];
    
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

    public function updatedSelectedPartner($value)
    {
        if ($value != 'All') {
            $selectedPartnerValue = str_replace('-', ' ', $value);
            $this->selectedPartnerId = Str::before($selectedPartnerValue, ' ');
            $model = Str::afterLast($selectedPartnerValue, ' ');
            $this->selectedPartnerType = 'App\Models\\' . $model;
        }
    }

    public function fetchData()
    {
        return Payable::searchPayables($this->search)
		->where('balance', '>', 0)
        ->when($this->selectedPartner != 'All', function ($query) {
            $query->where('partner_id', $this->selectedPartnerId)
                ->where('partner_type', $this->selectedPartnerType);
        })
        ->whereHas('payableTransactions')
        ->when($this->selectedPayable != 'All', function ($query) {
            $query->where('partner_type', $this->selectedPayable);
        })->orderByDesc('balance')->paginate();
    }

    public function render()
    {
        $payables = $this->fetchData();
        $totalPayables = PayableTransaction::whereNull('deleted_at')->where('type', 'add')->sum('balance');

        // Total amount due: sum of balances for payable transactions that are outstanding and due
        // Definition: balance > 0, type 'add', and due_date_at is not null and on or before today
        $today = now()->endOfDay();

        $totalAmountDue = PayableTransaction::whereNull('deleted_at')
            ->where('type', 'add')
            ->where('balance', '>', 0)
            ->whereNotNull('due_date_at')
            ->whereDate('due_date_at', '<=', $today)
            ->sum('balance');

        // Total paid: sum of disbursement amounts (payments made)
        $totalPaid = Disbursement::sum('amount');
        return view('livewire.payable.index', compact('payables', 'totalPayables', 'totalAmountDue', 'totalPaid'));
    }
}
