<?php

namespace App\Http\Livewire\PayableTransactions;

use App\Enums\PaymentTerms;
use App\Enums\PurchaseOrderState;
use App\Models\CompanyDetail;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\PayableTransaction;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Overview extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $dueDateType;

    public $queryString = [
        'dueDateType' => ['except' => 'All']
    ];

    protected function getListeners()
    {
        return [
            'updateRemarks' => '$refresh',
            'updateDueDate' => '$refresh',
        ];
    }

    private function getDueDateTypes()
    {
        return [
            "All", "current_and_upcoming",
            "past", "no_due_date", "created_today"
        ];
    }

    public function updatingSearch($value)
    {
        $this->reset('page');
    }
    
    public function updatedDueDateType()
    {
        $this->resetPage();
    }

    public function confirmCancel($payableId, $payableTransactionId)
    {
        return redirect()->route('payableTransactions.cancel', [$payableId, $payableTransactionId]);
    }

    public function confirm($payableId, $payableTransactionId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['payableId' => $payableId, 'payableTransactionId' => $payableTransactionId]);
    }

    public function cancelPurchaseOrder($purchaseOrderId)
    {
      return redirect()->route('purchaseOrders.cancel', $purchaseOrderId);
    }

    public function confirmCancelPurchaseOrder($purchaseOrderId)
    {
        $this->dispatchBrowserEvent('swal:confirmCancelPurchaseOrder', ['purchaseOrderId' => $purchaseOrderId]);
    }

    public function render()
    {
        $purchaseOrders = PurchaseOrder::select(
                                'purchase_orders.id',
                                'purchase_orders.due_date_at',
                                'purchase_orders.created_at',
                                DB::raw('null as payable_id,
                                    purchase_orders.supplier_id as partner_id,
                                    "App\\\Models\\\Supplier" as partner_type,
                                    purchase_orders.id as source_id,
                                    "App\\\Models\\\PurchaseOrder" as source_type,
                                    purchase_orders.total_amount as amount, 
                                    purchase_orders.total_amount as balance,
                                    purchase_orders.description as remarks,
                                    "purchase_order" as type')
                            )
                            ->join('suppliers', function ($query) {
                                $query->on('suppliers.id', '=', 'purchase_orders.supplier_id')
                                    ->when(trim($this->search), function ($query) {
                                        $query->where('suppliers.name', 'LIKE', '%' . trim($this->search) . '%');
                                    });
                            })
                            ->where('purchase_orders.state', PurchaseOrderState::IN_PROGRESS())
                            // ->where(function ($query) {
                            //     $query->where('purchase_orders.terms', PaymentTerms::COD)
                            //         ->orWhere('purchase_orders.terms', PaymentTerms::CBS);
                            // })
							->when(in_array(trim($this->dueDateType), $this->getDueDateTypes()), function ($query) {
                                switch ($this->dueDateType) {
                                    case 'current_and_upcoming':
                                        $query->whereDate('due_date_at', '>=', Carbon::today());
                                        break;
                                    case 'past':
                                        $query->whereDate('due_date_at', '<', Carbon::today());
                                        break;
                                    case 'no_due_date':
                                        $query->whereNull('due_date_at');
                                        break;
                                    case 'created_today':
                                        $query->whereDate('purchase_orders.created_at', Carbon::today());
                                        break;
                                }
                            });

        $transactions = PayableTransaction::with('payable', 'payable.partner')
                            ->select(
                                'payable_transactions.id',
                                'payable_transactions.due_date_at',
                                'payable_transactions.created_at',
                                'payable_transactions.payable_id',
                                'payables.partner_id',
                                'payables.partner_type',
                                'payable_transactions.source_id',
                                'payable_transactions.source_type',
                                'payable_transactions.amount',
                                'payable_transactions.balance',
                                'payable_transactions.remarks',
                                DB::raw('"payable_transaction" as type')
                            )
                            ->join('payables', 'payables.id', '=', 'payable_transactions.payable_id')
                            ->where('payable_transactions.balance', '>', 0)
                            ->when(in_array(trim($this->dueDateType), $this->getDueDateTypes()), function ($query) {
                                switch ($this->dueDateType) {
                                    case 'current_and_upcoming':
                                        $query->whereDate('due_date_at', '>=', Carbon::today());
                                        break;
                                    case 'past':
                                        $query->whereDate('due_date_at', '<', Carbon::today());
                                        break;
                                    case 'no_due_date':
                                        $query->whereNull('due_date_at');
                                        break;
                                    case 'created_today':
                                        $query->whereDate('payable_transactions.created_at', Carbon::today());
                                        break;
                                }
                            })->when(trim($this->search), function ($query) {
                                $query->whereHas('payable.partner', function ($query) {
                                    switch (get_class($query->getModel())) {
                                        case Supplier::class:
                                            $query->where('name', 'LIKE', '%' . trim($this->search) . '%');
                                            break;
                                        case Customer::class:
                                            $query->where('company', 'LIKE', '%' . trim($this->search) . '%')
                                                ->orWhere('personnel_name', 'LIKE', '%' . trim($this->search) . '%')
                                                ->orWhere('extension_name', 'LIKE', '%' . trim($this->search) . '%');
                                            break;
                                        case Employee::class:
                                            $query->where('first_name', 'LIKE', '%' . trim($this->search) . '%')
                                                        ->orWhere('middle_name', 'LIKE', '%' . trim($this->search) . '%')
                                                        ->orWhere('last_name', 'LIKE', '%' . trim($this->search) . '%');
                                            break;
                                        case CompanyDetail::class:
                                            $query->where('content', 'LIKE', '%' . trim($this->search) . '%');
                                            break;
                                    }
                                });
                            });

        $payableTransactions = $transactions
            ->union($purchaseOrders)
            ->orderBy('due_date_at')
            ->paginate();
        
        $dueDateTypes = $this->getDueDateTypes();

        return view('livewire.payable-transactions.overview', compact('payableTransactions', 'dueDateTypes'));
    }
}
