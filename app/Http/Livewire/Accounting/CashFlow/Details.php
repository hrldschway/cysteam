<?php

namespace App\Http\Livewire\Accounting\CashFlow;

use App\Enums\CartState;
use App\Enums\CashflowType;
use App\Enums\PaymentType;
use App\Models\AdvanceCashflowProjection;
use App\Models\BadOrder;
use App\Models\BorrowerApplication;
use App\Models\Cart;
use App\Models\CollectionTransaction;
use App\Models\Expense;
use App\Models\InventoryWithdrawal;
use App\Models\PayableTransaction;
use App\Models\ProjectedInventoryWithdrawal;
use App\Models\PurchaseInventoryProjection;
use App\Models\PurchaseOrder;
use App\Models\SalesReturn;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\WithPagination;
use LivewireUI\Modal\ModalComponent;

class Details extends ModalComponent
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $date;
    public $cashflowTemplateId;

    public function mount($date, $cashflowTemplateId)
    {
        $this->date = $date;
        $this->cashflowTemplateId = $cashflowTemplateId;
    }
    
    public static function modalMaxWidth(): string
    {
        return '9xl';
    }

    public function previousDay()
    {
        $date = Carbon::parse($this->date);
        $finalDate = $date->copy()->subDay();
        $this->date = Carbon::parse($finalDate)->format('Y-m-d');
        return $this->date;
    }

    public function nextDay()
    {
        $date = Carbon::parse($this->date);
        $finalDate = $date->copy()->addDay();
        $this->date = Carbon::parse($finalDate)->format('Y-m-d');
        return $this->date;
    }

    public function close()
    {
        $this->closeModal();
    }

    public function render()
    {
        // CASH IN
        $advanceCashInProjections = AdvanceCashflowProjection::where('date', $this->date)
            ->where('cashflow_template_id', $this->cashflowTemplateId)
            ->where('type', CashflowType::CASH_IN)
            ->orderByDesc('date')
            ->paginate(3);

        $carts = Cart::where('payment_type', PaymentType::CASH)
            ->where('state', CartState::COMPLETED)
            ->whereDate('receipt_date', $this->date)
            ->orderByDesc('receipt_date')
            ->paginate(3);

        $accountReceivables = CollectionTransaction::where('due_date_at', $this->date)
            ->where('balance', '>', 0)
            ->where('type', 'add')
            ->orderByDesc('due_date_at')
            ->paginate(3);

        $collectionTransactions = CollectionTransaction::where('due_date_at', $this->date)
            ->where('amount', '>', 0)
            ->where('type', 'payment')
            ->orderByDesc('due_date_at')
            ->paginate(3);

        $projectedInventoryWithdrawalCreditMemos = ProjectedInventoryWithdrawal::where('claimed_date', $this->date)
            ->where('cashflow_template_id', $this->cashflowTemplateId)
            ->where('is_confirmed', 1)
            ->where('is_claimed', 1)
            ->orderByDesc('claimed_date')
            ->paginate(3);

        // CASH OUT
        $advanceCashOutProjections = AdvanceCashflowProjection::where('date', $this->date)
            ->where('cashflow_template_id', $this->cashflowTemplateId)
            ->where('type', CashflowType::CASH_OUT)
            ->orderByDesc('date')
            ->paginate(3);

        $expenses = Expense::where('expense_at', $this->date)
            ->orderByDesc('expense_at')
            ->paginate(3);

        $purchaseOrders = PurchaseOrder::where('due_date_at', $this->date)
            ->where('state', 'In Progress')
            ->orderByDesc('due_date_at')
            ->paginate(3);

        $badOrders = BadOrder::where('date', $this->date)
            ->where('is_returned', false)
			->where('is_submitted', false)
            ->orderByDesc('date')
            ->paginate(3);

        $salesReturns = SalesReturn::where('date_at', $this->date)
            ->where('is_submitted', false)
            ->orderByDesc('date_at')
            ->paginate(3);

        $inventoryWithdrawals = InventoryWithdrawal::where('date', $this->date)
            ->where('is_submitted', true)
            ->orderByDesc('date')
            ->paginate(3);

        $payables = PayableTransaction::where('due_date_at', $this->date)
            ->where('type', 'add')
			->where('balance', '>', 0)
            ->orderByDesc('due_date_at')
            ->paginate(3);

        $disbursements = PayableTransaction::where('due_date_at', $this->date)
            ->where('type', 'payment')
            ->orderByDesc('due_date_at')
            ->paginate(3);

        $releasedLoans = BorrowerApplication::where('released_date', $this->date)
            ->whereNotNull('released_date')
            ->whereNotNull('received_date')
            ->orderByDesc('released_date')
            ->paginate(3);

        $forReleaseLoans = BorrowerApplication::where('released_date', $this->date)
            ->whereNotNull('released_date')
            ->whereNull('received_date')
            ->orderByDesc('released_date')
            ->paginate(3);

        // Inventory
        $totalInventoryValue = DB::table('inventories')->whereNull('deleted_at')
            ->select(DB::raw('SUM(quantity * purchase_price) as total_value'))->first()->total_value;

        $purchaseInventoryProjections = PurchaseInventoryProjection::where('date', $this->date)
            ->where('cashflow_template_id', $this->cashflowTemplateId)
            ->where('is_confirmed', true)
            ->orderByDesc('date')
            ->paginate(3);

        $projectedInventoryWithdrawals = ProjectedInventoryWithdrawal::where('date', $this->date)
            ->where('cashflow_template_id', $this->cashflowTemplateId)
            ->where('is_confirmed', true)
            ->orderByDesc('date')
            ->paginate(3);

        return view('livewire.accounting.cash-flow.details', 
            compact(
                'advanceCashInProjections',
                'carts',
                'accountReceivables',
                'collectionTransactions',
                'projectedInventoryWithdrawalCreditMemos',
                'advanceCashOutProjections',
                'expenses',
                'purchaseOrders',
                'badOrders',
                'salesReturns',
                'inventoryWithdrawals',
                'payables',
                'disbursements',
                'releasedLoans',
                'forReleaseLoans',
                'totalInventoryValue',
                'purchaseInventoryProjections',
                'projectedInventoryWithdrawals'
            )
        );
    }
}
