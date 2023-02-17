<?php

namespace App\Http\Livewire\Salespersons\Sales;

use App\Enums\CartState;
use App\Enums\ModeOfPayment;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Salesperson;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $salesperson;
    
    protected $paginationTheme = 'bootstrap';

    public $dateFilter = 'Today';

    public $selectedReceiptNumber = 'All';
    
    public $selectedModeOfPayment = 'All';

    public $selectedAccountType;

    public $search;

    public $startDateRange;

    public $endDateRange;

    public function mount($salespersonId)
    {
        $this->salesperson = Salesperson::find($salespersonId);
    }

    public function carts()
    { 
        $carts = Cart::where('salesperson_id', $this->salesperson->id)
            ->searchCarts($this->search)->where('state', CartState::COMPLETED)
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
                })->orderByDesc('id')->paginate();

        return $carts;
    }

    public function render()
    {
        $carts = Cart::where('salesperson_id', $this->salesperson->id)
        ->searchCarts($this->search)->where('state', CartState::COMPLETED)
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
            })->orderByDesc('id')->paginate();
        
        $modeOfPayments = ModeOfPayment::getValues();

        $totalCustomersCount = Customer::whereHas('carts')
        ->when($this->selectedAccountType == 'keyAccount', function ($query) {
                $query->where('is_key_account', 1);
        })->when($this->selectedAccountType == 'localAccount', function ($query) {
                $query->where('is_key_account', 0);
        })->count();

        return view('livewire.salespersons.sales.index', compact('carts', 'modeOfPayments', 'totalCustomersCount'));
    }
}
