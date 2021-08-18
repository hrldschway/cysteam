<?php

namespace App\Http\Livewire\PayableTransactions;

use App\Enums\PayableTransactionSourceType;
use App\Enums\PaymentTerms;
use App\Models\Customer;
use App\Models\Disbursement;
use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Models\Supplier;
use Carbon\Carbon;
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
            })->when($sourceType != Disbursement::class, function($query) {
                $query->where('balance', '>', 0);
            })
            // ->when($this->isPurchaseOrderCod == true, function ($query) {
            //   $query->whereHas('payable.partner', function ($query) {
            //     if (get_class($query->getModel()) == Supplier::class) {
            //       // $query->whereHas('purchaseOrders', function ($query) {
            //       //   //
            //       // })

            //       $query->select('id');
            //     }
            //   });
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
      // if ($value == false) {
      //   $this->isPurchaseOrderCod = true;
      // } else {
      //   $this->isPurchaseOrderCod = false;
      // }

      // $payable = Payable::where('partner_type', Supplier::class)->count();
      //   dd($payable);

      $pt = PayableTransaction::with('payable', 'payable.partner')
            ->whereHas('payable.partner', function ($query) {
              if (get_class($query->getModel()) == Supplier::class) {
                $query->whereHas('purchaseOrders');
              }
          })->count();


      dd($pt);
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
