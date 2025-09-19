<?php

namespace App\Http\Livewire\Receipt;

use App\Enums\CartState;
use App\Enums\ModeOfPayment;
use App\Models\Cart;
use App\Traits\Receiptable;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class CancelledReceipts extends Component
{
    use LivewireAlert, Receiptable, WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'selectedReceiptNumber' => ['except' => 'All'],
        'selectedModeOfPayment' => ['except' => 'All'],
        'selectedAccountType' => ['except' => 'All'],
        'startDateRange' => ['except' => '', 'as' => 'start'],
        'endDateRange' => ['except' => '', 'as' => 'end'],
    ];

    public $search;
    public $selectedAccountType = 'All';
    public $selectedReceiptNumber = 'All';
    public $selectedModeOfPayment = 'All';
    public $startDateRange;
    public $endDateRange;

    protected function getListeners()
    {
        return [
            'generateCartReceipt'
        ];
    }

    public function carts()
    {
        $query = Cart::searchCarts($this->search)
            ->where('state', CartState::VOID)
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
            'text' => 'This is a cancelled transaction. View anyway?',
            'showConfirmButton' => true,
            'onConfirmed' => 'generateCartReceipt',
            'confirmButtonText' => 'Yes, View',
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

    public function render()
    {
        $carts = $this->carts()->orderByDesc('updated_at')->paginate();
        $modeOfPayments = ModeOfPayment::getValues();

        return view('livewire.receipt.cancelled-receipts', compact(
            'carts',
            'modeOfPayments'
        ));
    }
}
