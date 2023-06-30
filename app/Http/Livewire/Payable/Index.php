<?php

namespace App\Http\Livewire\Payable;

use App\Enums\CompanyDetailType;
use App\Enums\PayablePartnerType;
use App\Http\Resources\PayableTransactionCollection;
use App\Models\CompanyDetail;
use App\Models\Employee;
use App\Models\EmployeeBenefitType;
use App\Models\Payable;
use App\Models\PayslipDeductionType;
use App\Models\Supplier;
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
        $totalPayables = Payable::select('balance')->sum('balance');
            
        return view('livewire.payable.index', compact('payables', 'totalPayables'));
    }
}
