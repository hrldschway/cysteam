<?php

namespace App\Http\Livewire\Payable;

use App\Models\Disbursement;
use App\Models\EmployeeLoan;
use App\Models\Expense;
use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Models\Payroll;
use App\Models\PurchaseOrder;
use Livewire\Component;
use Livewire\WithPagination;

class Transaction extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $payableId;

    public $startDateRange, $endDateRange;

    public $selectedPayableTransaction;

    protected $queryString = [
        'selectedPayableTransaction' => ['except' => 'All'],
        'startDateRange' => ['except' => null],
        'endDateRange' => ['except' => null]
    ];

    protected function getListeners()
    {
        return [
            'updateRemarks' => '$refresh',
            'updateDueDate' => '$refresh',
        ];
    }

    public function confirmCancel($payableId, $payableTransactionId)
    {
      return redirect()->route('payableTransactions.cancel', [$payableId, $payableTransactionId]);
    }

    public function confirm($payableId, $payableTransactionId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['payableId' => $payableId, 'payableTransactionId' => $payableTransactionId]);
    }

    public function getPayableTransactions(Payable $payable)
    {
        $payableTransactions = PayableTransaction::where('payable_id', $payable->id);

        if ($this->selectedPayableTransaction != 'All') {
            $payableTransactions->when($this->selectedPayableTransaction == 'isExpense', function ($query) {
                $query->where('source_type', Expense::class);
            })->when($this->selectedPayableTransaction == 'isPurchaseOrder', function ($query) {
                $query->where('source_type', PurchaseOrder::class);
            })->when($this->selectedPayableTransaction == 'isDisbursement', function ($query) {
                $query->where('source_type', Disbursement::class);
            })->when($this->selectedPayableTransaction == 'isPayroll', function ($query) {
                $query->where('source_type', Payroll::class);
            })->when($this->selectedPayableTransaction == 'isLoan', function ($query) {
                $query->where('source_type', EmployeeLoan::class);
            })->when($this->selectedPayableTransaction == 'outstandingBalance', function ($query) {
                $query->where('balance', '>', 0)->where('source_type', '!=', Disbursement::class);
            });
        }
        
        if (checkIfValidDate($this->startDateRange) && checkIfValidDate($this->endDateRange)) {
            $payableTransactions = $payableTransactions
                ->whereBetween('due_date_at', [$this->startDateRange, $this->endDateRange]);
        }
        
        return $payableTransactions->orderByDesc('id')->paginate();
    }

    public function mount($payableId)
    {
        $this->payableId = $payableId;
    }

    public function render()
    {
        $payable = Payable::find($this->payableId);

        $payableTransactions = $this->getPayableTransactions($payable);
		$totalBalance = PayableTransaction::whereNull('deleted_at')->where('payable_id', $this->payableId)->where('type', 'add')->sum('balance');
        $totalAmountPaid = Disbursement::where('partner_id', $payable->partner_id)->where('partner_type', $payable->partner_type)->sum('amount');

        return view('livewire.payable.transaction', compact('payable', 'payableTransactions', 'totalBalance', 'totalAmountPaid'));
    }
}
