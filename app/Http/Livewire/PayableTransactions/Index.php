<?php

namespace App\Http\Livewire\PayableTransactions;

use App\Enums\PayableTransactionSourceType;
use App\Models\PayableTransaction;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $sourceType;

    public $queryString = [
        'search' => ['except' => ''],
        'sourceType' => ['except' => 'All']
    ];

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
                    $query->where('name', 'LIKE', '%' . trim($this->search) . '%');
                });
            })->orderByDesc('due_date_at')->paginate();

        return $payableTransactions;
    }

    public function updatedSearch($value)
    {
        $this->reset('page');
    }
    
    public function render()
    {
        $payableTransactions = $this->getPayableTransactions();

        $payableTransactionSourceTypes = $this->getPayableTransactionSourceTypes();

        return view('livewire.payable-transactions.index', 
            compact('payableTransactions', 'payableTransactionSourceTypes'));
    }
}
