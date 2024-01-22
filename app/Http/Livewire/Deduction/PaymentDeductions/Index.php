<?php

namespace App\Http\Livewire\Deduction\PaymentDeductions;

use App\Models\CollectionTransaction;
use App\Models\Deduction;
use App\Models\WalletTransaction;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    public $collectionTransaction;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteDeduction'
        ];
    }

    public function mount($collectionTransactionId)
    {
        $this->collectionTransaction = CollectionTransaction::find($collectionTransactionId);
    }

    public function delete(Deduction $deduction)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Deduction',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteDeduction',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['deduction' => $deduction->id]
        ]);
    }

    public function deleteDeduction($data)
    {
        if ($deduction = Deduction::find(Arr::get($data, 'data.deduction'))) {

            $deductionWalletTransaction = WalletTransaction::where('source_id', $deduction->id)
                ->where('source_type', get_class($deduction))->first();
            $deductionWalletTransaction->delete();

            $deduction->delete();

            $this->emitTo('payment.form', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The deduction has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $deductions = Deduction::where('collection_transaction_id', $this->collectionTransaction->id)
            ->orderByDesc('id')->paginate(5);

        return view('livewire.deduction.payment-deductions.index', 
            compact('deductions'));
    }
}
