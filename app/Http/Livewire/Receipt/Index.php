<?php

namespace App\Http\Livewire\Receipt;

use App\Enums\CartState;
use App\Enums\ModeOfPayment;
use App\Enums\NetworkFlowOperationType;
use App\Models\Cart;
use App\Traits\Receiptable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, Receiptable, WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'selectedReceiptNumber' => ['except' => 'All'],
        'selectedModeOfPayment' => ['except' => 'All'],
        'selectedAccountType' => ['except' => 'All'],
        'selectedNFOType' => ['except' => 'All'],
        'startDateRange' => ['except' => '', 'as' => 'start'],
        'endDateRange' => ['except' => '', 'as' => 'end'],
    ];

    public $search;
    public $selectedAccountType = 'All';
    public $selectedReceiptNumber = 'All';
    public $selectedModeOfPayment = 'All';
    public $selectedNFOType = 'All';
    public $startDateRange;
    public $endDateRange;
    public $nfoTypes;

    protected function getListeners()
    {
        return [
            'generateCartReceipt'
        ];
    }

    protected function getNFOStats()
    {
        $states = array_merge(['None'], NetworkFlowOperationType::getValues());
        $subquery = DB::table('carts')
            ->selectRaw("'None' AS state")
            ->whereNotIn('nfo_state', $states)
            ->limit(1);
        foreach ($states as $state) {
            $subquery->union(DB::table('carts')->selectRaw("'$state' AS state"));
        }
        return DB::table(DB::raw("({$subquery->toSql()}) AS all_states"))
            ->mergeBindings($subquery)
            ->selectRaw("IFNULL(all_states.state, 'None') AS nfo_state, COUNT(carts.nfo_state) AS count")
            ->leftJoin('carts', 'all_states.state', '=', 'carts.nfo_state')
            ->groupBy('all_states.state')
            ->get();
    }

    public function filterNFOStats(string $nfoType)
    {
        $this->selectedNFOType = $nfoType;
    }

    public function carts()
    {
        $query = Cart::searchCarts($this->search)
            ->where('state', CartState::COMPLETED)
            ->when($this->startDateRange && $this->endDateRange, function ($query) {
                $query->whereDate('receipt_date', '>=', $this->startDateRange)
                    ->whereDate('receipt_date', '<=', $this->endDateRange);
            });

        if ($this->selectedReceiptNumber !== 'All') {
            $query->whereNotNull($this->selectedReceiptNumber);
        }

        if ($this->selectedModeOfPayment !== 'All') {
            $query->where('payment_type', $this->selectedModeOfPayment);
        }

        if (in_array($this->selectedNFOType, NetworkFlowOperationType::getValues())) {
            $query->where('nfo_state', $this->selectedNFOType);
        }

        if ($this->selectedNFOType == 'None') {
            $query->whereNull('nfo_state');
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

    public function checkIfHasCartReceipt(Cart $cart)
    {
        if ($hasCartReceipt = $cart->receipts()->exists()) {
            return redirect()->route('reports.receiptDetail', $cart->id);
        }
        $this->alert('warning', 'No Receipt Found', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Generate receipt for the current version of cart?',
            'showConfirmButton' => true,
            'onConfirmed' => 'generateCartReceipt',
            'confirmButtonText' => 'Yes',
            'showCancelButton' => true,
            'onDismissed' => '',
            'data' => ['cartId' => $cart->id]
        ]);
    }

    public function generateCartReceipt(array $data)
    {
        if ($cart = Cart::where('id', Arr::get($data, 'data.cartId'))->first()) {
            $this->generateReceipt($cart, true);
            return redirect()->route('reports.receiptDetail', $cart->id);
        }
    }

    public function mount()
    {
        $this->nfoTypes = array_merge(['None'], NetworkFlowOperationType::getValues());
    }

    public function render()
    {
        $carts = $this->carts()->orderByDesc('receipt_date')->paginate();
        $modeOfPayments = ModeOfPayment::getValues();
        $nfoStats = $this->getNFOStats();

        return view('livewire.receipt.index', compact(
            'carts',
            'modeOfPayments',
            'nfoStats'
        ));
    }
}
