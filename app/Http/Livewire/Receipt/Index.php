<?php

namespace App\Http\Livewire\Receipt;

use App\Enums\CartState;
use App\Enums\ModeOfPayment;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\User;
use App\Scopes\CartReportScope;
use App\Scopes\SupplierReportScope;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $dateFilter = 'Today';

    public $selectedReceiptNumber = 'All';
    
    public $selectedModeOfPayment = 'All';

    public $selectedAccountType;

    public $search;

    public $startDateRange;

    public $endDateRange;

    public function carts()
    { 
        $carts = Cart::searchCarts($this->search)->where('state', CartState::COMPLETED)
                ->when($this->startDateRange && $this->endDateRange, function($query) {
                    $query->whereDate('created_at', '>=', $this->startDateRange)
                        ->whereDate('created_at', '<=', $this->endDateRange);
                })->when($this->selectedReceiptNumber != 'All', function ($query) {
                    $query->whereNotNull($this->selectedReceiptNumber);
                })->when($this->selectedModeOfPayment != 'All', function ($query) {
                    $query->where('payment_type', $this->selectedModeOfPayment);
                })->when($this->selectedAccountType == 'keyAccount', function ($query) {
                    $query->whereHas('customer', function ($query) {
                        $query->where('is_key_account', 1);
                    });
                })->when($this->selectedAccountType == 'localAccount', function ($query) {
                    $query->whereHas('customer', function ($query) {
                        $query->where('is_key_account', 0);
                    });
                })->withoutGlobalScope(CartReportScope::class);

        return $carts;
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
        })->withoutGlobalScope(CartReportScope::class);

        $paymentTypes = $receiptPaymentTypes->groupBy('payment_type')
        ->orderByDesc('carts_total_sales')->get();

        $totalCarts = $this->carts()->get();
        $carts = $this->carts()->orderByDesc('id')->paginate();

        $totalCustomersCount = Customer::whereHas('carts')
        ->when($this->selectedAccountType == 'keyAccount', function ($query) {
                $query->where('is_key_account', 1);
        })->when($this->selectedAccountType == 'localAccount', function ($query) {
                $query->where('is_key_account', 0);
        })->withoutGlobalScope(CartReportScope::class)->count();
        
        $totalCartsCount = $totalCarts->count();
        $totalEmployeesCount = User::whereHas('carts')->count();
        $totalSales = $totalCarts->sum('total_sales');
        
        $modeOfPayments = ModeOfPayment::getValues();

        return view('livewire.receipt.index', 
            compact('carts', 'totalCartsCount', 'totalCustomersCount', 
            'totalEmployeesCount', 'totalSales', 'modeOfPayments', 'paymentTypes'));
    }
}
