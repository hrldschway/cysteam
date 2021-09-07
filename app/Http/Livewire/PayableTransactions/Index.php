<?php

namespace App\Http\Livewire\PayableTransactions;

use App\Enums\PayableTransactionSourceType;
use App\Enums\PaymentTerms;
use App\Enums\PurchaseOrderState;
use App\Models\Customer;
use App\Models\Disbursement;
use App\Models\Payable;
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

    public $isPurchaseOrderCod = true;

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
            ->when(in_array($sourceType, $this->getPayableTransactionSourceTypes()), function($query) use($sourceType) {
                $query->where('source_type', $sourceType);
            })->when(trim($this->search), function($query) {
                $query->whereHas('payable.partner', function($query) {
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
            })->when(in_array(trim($this->dueDateType), $this->getDueDateTypes()), function($query) {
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
            })
            ->when($sourceType != Disbursement::class, function($query) {
                $query->where('balance', '>', 0);
            })
            // ->when($this->isPurchaseOrderCod == true, function ($query) {
            //     $query->join('payables', 'payables.id', '=', 'payable_transactions.payable_id')
            //       ->select('payables.partner_id', 'purchase_orders.id')
            //       ->join('suppliers', 'suppliers.id', '=', 'payables.partner_id')
            //       ->join('purchase_orders', 'purchase_orders.supplier_id', '=', 'suppliers.id')
            //       ->where('purchase_orders.terms', PaymentTerms::COD)
            //       ->where('purchase_orders.state', PurchaseOrderState::IN_PROGRESS);
            // })

            // ->when($this->isPurchaseOrderCod == true, function ($query) {
            //     $query->select('purchase_orders.supplier_id as partner_id,
            //                 App\\Models\\Supplier as partner_type,
            //                 purchase_orders.id as source_id,
            //                 App\\Models\\PurchaseOrder as source_type,
            //                 purchase_orders.total_amount as amount,
                            
            //                 purchase_orders.due_date_at')
            //             ->join('payables', 'payables.partner_id', '=', 'purchase_orders.supplier_id')
            //             ->where('purchase_orders.terms', PaymentTerms::COD)
            //             ->where('payables.partner_type', 'App\Models\Supplier');
            // })
            ->orderBy('due_date_at')->paginate();

        return $payableTransactions;
    }

    public function updatedSearch($value)
    {
        $this->reset('page');
    }

    public function include($value)
    {
        // dd($this->getPayableTransactions());
        $sourceType = 'App\\Models\\' . trim($this->sourceType);

        $pt = PayableTransaction::with('payable')
                ->join('payables', 'payables.id', '=', 'payable_transactions.payable_id')
                ->join('purchase_orders', 'purchase_orders.supplier_id', '=', 'payables.partner_id')
                ->where('payables.partner_type', Supplier::class)
                ->where('purchase_orders.terms', PaymentTerms::COD)
                ->get();

        dd($pt);
            

        if ($value == false) {
            $this->isPurchaseOrderCod = true;
        } else {
            $this->isPurchaseOrderCod = false;
        }


        // $payable = Payable::where('partner_type', Supplier::class)->count();
        //   dd($payable);

        // $pt = Payable::where('partner_type', Supplier::class)
        //         ->select('payables.partner_id', 'purchase_orders.id')
        //         ->join('suppliers', 'suppliers.id', '=', 'payables.partner_id')
        //         ->join('purchase_orders', 'purchase_orders.supplier_id', '=', 'suppliers.id')
        //         ->where('purchase_orders.terms', PaymentTerms::COD)
        //         ->where('purchase_orders.state', PurchaseOrderState::IN_PROGRESS)
        // ->get();

        // dd($pt);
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
        $payableTransactions = $this->getPayableTransactions();
        // dd($payableTransactions);

        $payableTransactionSourceTypes = $this->getPayableTransactionSourceTypes();

        $dueDateTypes = $this->getDueDateTypes();

        return view('livewire.payable-transactions.index',
            compact('payableTransactions', 'payableTransactionSourceTypes', 'dueDateTypes'));
    }
}
