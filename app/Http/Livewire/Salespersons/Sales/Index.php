<?php

namespace App\Http\Livewire\Salespersons\Sales;

use App\Enums\CartState;
use App\Enums\ModeOfPayment;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Salesperson;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
        'selectedAccountType' => ['except' => 'All'],
        'selectedReceiptNumber' => ['except' => 'All'],
        'selectedModeOfPayment' => ['except' => 'All'],
        'start' => ['except' => null],
        'end' => ['except' => null],
    ];

    public $search;
    public $salesperson;
    public $dateFilter = 'Today';
    public $selectedAccountType = 'All';
    public $selectedReceiptNumber = 'All';
    public $selectedModeOfPayment = 'All';
    public $start;
    public $end;

    public function mount(Request $request, $salespersonId)
    {
        $this->salesperson = Salesperson::find($salespersonId);
        
        $this->start = $request->start;
        $this->end = $request->end;
    }

    public function carts()
    {
        $carts = Cart::where('salesperson_id', $this->salesperson->id)
            ->searchCarts($this->search)->where('state', CartState::COMPLETED)
            ->when($this->start && $this->end, function ($query) {
                $query->whereDate('created_at', '>=', $this->start)
                    ->whereDate('created_at', '<=', $this->end);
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

    public function close()
    {
        $this->start = null;
        $this->end = null;
    }

    public function render()
    {
        $carts = $this->carts();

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
