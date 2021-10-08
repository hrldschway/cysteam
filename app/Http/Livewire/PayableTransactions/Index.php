<?php

namespace App\Http\Livewire\PayableTransactions;

use App\Enums\PayableTransactionSourceType;
use App\Enums\PaymentTerms;
use App\Enums\PurchaseOrderState;
use App\Models\Customer;
use App\Models\Disbursement;
use App\Models\PayableTransaction;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $sourceType;

    public $dueDateType;

    public $queryString = [
        'search' => ['except' => ''],
        'sourceType' => ['except' => 'All'],
        'dueDateType' => ['except' => 'All']
    ];

    private function getDueDateTypes()
    {
        return [
            "All", "current_and_upcoming",
            "past", "no_due_date",
        ];
    }

    private function getPayableTransactionSourceTypes()
    {
        return PayableTransactionSourceType::getValues();
    }

    private function getPayableTransactions()
    {
        $sourceType = 'App\\Models\\' . trim($this->sourceType);

        $payableTransactions = PayableTransaction::with('payable', 'payable.partner')
            ->when(in_array($sourceType, $this->getPayableTransactionSourceTypes()), function ($query) use ($sourceType) {
                $query->where('source_type', $sourceType);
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
                    }
                });
            })->when(in_array(trim($this->dueDateType), $this->getDueDateTypes()), function ($query) {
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
                }
            })->when($sourceType != Disbursement::class, function ($query) {
                $query->where('balance', '>', 0);
            })->orderBy('due_date_at')->paginate();

        return $payableTransactions;
    }

    public function updatedSearch($value)
    {
        $this->reset('page');
    }

    public function confirmCancel($payableId, $payableTransactionId)
    {
        return redirect()->route('payableTransactions.cancel', [$payableId, $payableTransactionId]);
    }

    public function confirm($payableId, $payableTransactionId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['payableId' => $payableId, 'payableTransactionId' => $payableTransactionId]);
    }

    public function render()
    {
        // $this->test();
        // dd('wtf');

        // $payableTransactions = $this->getPayableTransactions();

        $payableTransactions = $this->test();

        $payableTransactionSourceTypes = $this->getPayableTransactionSourceTypes();

        $dueDateTypes = $this->getDueDateTypes();

        return view(
            'livewire.payable-transactions.index',
            compact('payableTransactions', 'payableTransactionSourceTypes', 'dueDateTypes')
        );
    }

    public function test()
    {
        $sourceType = 'App\\Models\\' . trim($this->sourceType);

        $transactions = PayableTransaction::select('payable_transactions.id', 
                                    'payable_transactions.due_date_at',
                                    'payable_transactions.payable_id',
                                    'payable_transactions.source_id',
                                    'payable_transactions.source_type',
                                    'payable_transactions.amount',
                                    'payable_transactions.balance',
                                    'payable_transactions.remarks',
                                    // DB::raw('payable_transactions.balance as amount')
                                )
                                ->join('payables', function ($query) {
                                    $query->on('payables.id', '=', 'payable_transactions.payable_id')
                                        ->when(trim($this->search), function ($query) {
                                            $query->whereHas('payables.partner', function ($query) {
                                                switch (get_class($query->getModel())) {
                                                    case Supplier::class:
                                                        $query->where('name', 'LIKE', '%' . trim($this->search) . '%');
                                                        break;
                                                    case Customer::class:
                                                        $query->where('company', 'LIKE', '%' . trim($this->search) . '%')
                                                            ->orWhere('personnel_name', 'LIKE', '%' . trim($this->search) . '%')
                                                            ->orWhere('extension_name', 'LIKE', '%' . trim($this->search) . '%');
                                                        break;
                                                }
                                            });
                                        });
                                })
                                // ->join('suppliers', function ($query) {
                                //     $query->on('suppliers.id', '=', 'payable_transaction+s.payable_id')
                                //         ->when(trim($this->search), function ($query) {
                                //             $query->where('name', 'LIKE', '%' . trim($this->search) . '%');
                                //         });
                                // })
                                // ->where('payable_transactions.due_date_at', '!=', null)
                                // ->where('payable_transactions.due_date_at', today())
                                ->where('payable_transactions.balance', '>', 0)
                                // ->where('payable_transactions.source_type', 'App\Models\PurchaseOrder')
                                ->when(in_array(trim($this->dueDateType), $this->getDueDateTypes()), function ($query) {
                                    switch ($this->dueDateType) {
                                        case 'current_and_upcoming':
                                            $query->whereDate('payable_transactions.due_date_at', '>=', Carbon::today());
                                            break;
                                        case 'past':
                                            $query->whereDate('payable_transactions.due_date_at', '<', Carbon::today());
                                            break;
                                        case 'no_due_date':
                                            $query->whereNull('payable_transactions.due_date_at');
                                            break;
                                    }
                                })
                                ->when(in_array($sourceType, $this->getPayableTransactionSourceTypes()), function ($query) use ($sourceType) {
                                    $query->where('payable_transactions.source_type', $sourceType);
                                })
                                ->when($sourceType != Disbursement::class, function ($query) {
                                    $query->where('payable_transactions.balance', '>', 0);
                                })
                                ->groupBy('payable_transactions.id', 
                                'payable_transactions.due_date_at', 'payable_transactions.remarks', 'payable_transactions.amount',
                                'payable_transactions.payable_id', 'payable_transactions.balance', 'payable_transactions.source_type'
                                , 'payable_transactions.source_id')
                                ->orderBy('payable_transactions.due_date_at')
                                // ->get()
                                ;

        // dump($transactions->get());

        $purchaseOrders = PurchaseOrder::select('purchase_orders.id',
                            // 'purchase_orders.supplier_id', 
                            // 'suppliers.name',
                            'purchase_orders.due_date_at', 
                            DB::raw('
                            purchase_orders.supplier_id as payable_id,
                            purchase_orders.id as source_id,  
                            "App\\\Models\\\PurchaseOrder" as source_type,
                            purchase_orders.total_amount as amount, 
                            purchase_orders.total_amount as balance,
                            purchase_orders.description as remarks'))
                            ->join('suppliers', function ($query) {
                                $query->on('suppliers.id', '=', 'purchase_orders.supplier_id')
                                    ->when(trim($this->search), function ($query) {
                                        $query->where('name', 'LIKE', '%' . trim($this->search) . '%');
                                    });
                            })
                            ->when(in_array(trim($this->dueDateType), $this->getDueDateTypes()), function ($query) {
                                switch ($this->dueDateType) {
                                    case 'current_and_upcoming':
                                        $query->whereDate('payable_transactions.due_date_at', '>=', Carbon::today());
                                        break;
                                    case 'past':
                                        $query->whereDate('payable_transactions.due_date_at', '<', Carbon::today());
                                        break;
                                    case 'no_due_date':
                                        $query->whereNull('payable_transactions.due_date_at');
                                        break;
                                }
                            })
                            ->when($sourceType == PayableTransactionSourceType::PURCHASE_ORDER(), function ($query) use ($sourceType) {
                                $query->where('payable_transactions.source_type', $sourceType);
                            })
                            ->where('purchase_orders.state', PurchaseOrderState::IN_PROGRESS())
                            ->where('purchase_orders.terms', PaymentTerms::COD)
                            ->orWhere('purchase_orders.terms', PaymentTerms::CBS)
                            ->groupBy('purchase_orders.id',
                            'purchase_orders.supplier_id',
                            // 'suppliers.name',
                            'purchase_orders.due_date_at', 'purchase_orders.total_amount', 'purchase_orders.description')
                            ->orderBy('purchase_orders.due_date_at')
                            // ->get()
                            ;

        // dd($purchaseOrders->get());
        // dd($transactions->union($purchaseOrders)->get());
        // dd($transactions->merge($purchaseOrders));

        // foreach ($transactions->union($purchaseOrders)->get() as $transaction) {
        //     dump($transaction);
        // }
        // dd('wtf');

        // return $transactions;

        // return $transactions->merge($purchaseOrders);

        return $transactions->union($purchaseOrders)->get();
    }
}
