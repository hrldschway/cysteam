<?php

namespace App\Http\Livewire\Receipt;

use App\Enums\CartState;
use App\Enums\ModeOfPayment;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'selectedReceiptNumber' => ['except' => 'All'],
        'selectedModeOfPayment' => ['except' => 'All'],
        'selectedAccountType' => ['except' => 'All'],
        'startDateRange' => ['except' => null],
        'endDateRange' => ['except' => null],
    ];

    public $search;
    public $dateFilter = 'Today';
    public $selectedAccountType = 'All';
    public $selectedReceiptNumber = 'All';
    public $selectedModeOfPayment = 'All';
    public $startDateRange;
    public $endDateRange;

    public function carts()
    { 
        $query = Cart::searchCarts($this->search)
            ->where('state', CartState::COMPLETED)
            ->when($this->startDateRange && $this->endDateRange, function($query) {
                $query->whereDate('created_at', '>=', $this->startDateRange)
                    ->whereDate('created_at', '<=', $this->endDateRange);
            });

        if ($this->selectedReceiptNumber !== 'All') {
            $query->whereNotNull($this->selectedReceiptNumber);
        }

        if ($this->selectedModeOfPayment !== 'All') {
            $query->where('payment_type', $this->selectedModeOfPayment);
        }

        if ($this->selectedAccountType === 'keyAccount') {
            $query->whereHas('customer', function ($query) {
                $query->where('is_key_account', 1);
            });
        } elseif ($this->selectedAccountType === 'localAccount') {
            $query->whereHas('customer', function ($query) {
                $query->where('is_key_account', 0);
            });
        }

        return $query;
    }

    public function render()
    {  
        $receiptPaymentTypes = Cart::selectRaw("sum(carts.total_sales) as carts_total_sales,
        (carts.payment_type) as payment_types")->where('state', CartState::COMPLETED)
        ->when($this->startDateRange && $this->endDateRange, function($query) {
            $query->whereDate('created_at', '>=', $this->startDateRange)
                ->whereDate('created_at', '<=', $this->endDateRange);
        })->when($this->selectedAccountType == 'keyAccount', function ($query) {
            $query->whereHas('customer', function ($query) {
                $query->where('is_key_account', 1);
            });
        })->when($this->selectedAccountType == 'localAccount', function ($query) {
            $query->whereHas('customer', function ($query) {
                $query->where('is_key_account', 0);
            });
        });

        $paymentTypes = $receiptPaymentTypes->groupBy('payment_type')
        ->orderByDesc('carts_total_sales')->get();

        $totalCarts = $this->carts()->get();
        $carts = $this->carts()->orderByDesc('id')->paginate();

        $totalCustomersCount = Customer::whereHas('carts')
        ->when($this->selectedAccountType == 'keyAccount', function ($query) {
                $query->where('is_key_account', 1);
        })->when($this->selectedAccountType == 'localAccount', function ($query) {
                $query->where('is_key_account', 0);
        })->count();
        
        $totalCartsCount = $totalCarts->count();
        $totalEmployeesCount = User::whereHas('carts')->count();
        $totalSales = $totalCarts->sum('total_sales');
        
        $modeOfPayments = ModeOfPayment::getValues();

        return view('livewire.receipt.index', 
            compact('carts', 'totalCartsCount', 'totalCustomersCount', 
            'totalEmployeesCount', 'totalSales', 'modeOfPayments', 'paymentTypes'));
    }
}
