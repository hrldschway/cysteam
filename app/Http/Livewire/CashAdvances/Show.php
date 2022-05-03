<?php

namespace App\Http\Livewire\CashAdvances;

use App\Enums\CashAdvanceTransactionType;
use App\Models\CashAdvance;
use App\Models\CashAdvanceTransaction;
use App\Models\Employee;
use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Traits\PayableTransactionTrait;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use LivewireAlert, PayableTransactionTrait, WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $cashAdvanceId, $cashAdvanceTransactionId;

    public $employee_id, $payslip_id, $amount, $date;
    public $isEditModal = false;
    public $isModal = false;
    public $isButtonEnabled = true;

    public $hasCashAdvance = true;

    protected function rules()
    {
        return [
            'payslip_id' => ['nullable', 'exists:payslips,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'date' => ['required', 'date'],
        ];
    }

    protected function validationAttributes()
    {
        return [
            'payslip_id' => 'payslip',
        ];
    }

    protected function getListeners()
    {
        return [
            'deleteCashAdvanceTransaction'
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'payslip_id',
            'amount',
            'date',
            'isButtonEnabled'
        ]);
    }

    protected function getEmployeePayable()
    {
        $payable = Payable::where('partner_type', Employee::class)
            ->where('partner_id', $this->employee_id)->first();
        if (!$payable) {
            $payable = new Payable([
                'partner_type' => Employee::class,
                'partner_id' => $this->employee_id,
                'balance' => 0,
                'last_payment' => 0,
            ]);
            $payable->save();
        }
        return $payable;
    }

    public function openCreateModal()
    {
        $this->resetForm();

        $this->dispatchBrowserEvent('load-payslips');

        $this->isModal = true;
    }

    public function openEditCashAdvanceModal(CashAdvanceTransaction $cashAdvanceTransaction)
    {
        $this->resetForm();

        $this->cashAdvanceTransactionId = $cashAdvanceTransaction->id;
        $this->amount = $cashAdvanceTransaction->amount;
        $this->date = $cashAdvanceTransaction->date;

        $this->dispatchBrowserEvent('load-payslips');

        $this->isModal = true;
        $this->isEditModal = true;
    }

    public function closeModal()
    {
        $this->isModal = false;
        $this->isEditModal = false;
        $this->emit('reset-select-options');
    }

    public function store()
    {
        $validatedData = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $this->isButtonEnabled = false;

        $cashAdvance = CashAdvance::find($this->cashAdvanceId);
        $transaction = CashAdvanceTransaction::find($this->cashAdvanceTransactionId);

        if ($transaction) {

            if ($transaction->transaction_type == CashAdvanceTransactionType::ADD) {
                $cashAdvance->amount = $cashAdvance->amount - $transaction->amount;
            } elseif ($transaction->transaction_type == CashAdvanceTransactionType::SUBRACT) {
                $cashAdvance->amount = $cashAdvance->amount + $transaction->amount;
            }

            $cashAdvance->save();
        }

        $originalAmount = object_get($transaction, 'amount', 0);

        $cashAdvanceTransaction = CashAdvanceTransaction::updateOrCreate(
            ['id' => $this->cashAdvanceTransactionId],
            [
                'cash_advance_id' => $cashAdvance->id,
                'transaction_type' => CashAdvanceTransactionType::ADD,
                'amount' => $validatedData['amount'],
                'date' => $validatedData['date']
            ]
        );

        if ($validatedData['payslip_id']) {
            $cashAdvanceTransaction->payslip_id = $validatedData['payslip_id'];
        }

        $cashAdvanceTransaction->save();

        $this->updateCashAdvanceAmount($cashAdvance);

        $payable = $this->getEmployeePayable();

        $payableTransaction = PayableTransaction::where('payable_id', $payable->id)
            ->where('source_type', CashAdvanceTransaction::class)
            ->where('source_id', $cashAdvanceTransaction->id)->first();

        if ($payableTransaction) {
            $payableTransaction->amount = $cashAdvanceTransaction->amount;
            $payableTransaction->balance = $cashAdvanceTransaction->amount;
            $payableTransaction->save();

            if ($payableTransaction->amount > $originalAmount) {
                $payable->balance += abs($payableTransaction->amount - $originalAmount);
            } else {
                $payable->balance -= abs($payableTransaction->amount - $originalAmount);
            }

            $payable->save();
        } else {
            $this->createPayableTransaction($cashAdvanceTransaction, $payable->id, $cashAdvanceTransaction->amount, 'add', null, $cashAdvanceTransaction->date);
        }

        session()->flash('message', 'Cash Advances was added!');

        $this->closeModal();
    }

    public function updateCashAdvanceAmount(CashAdvance $cashAdvance)
    {
        $cashAdvanceAmount = $cashAdvance->cashAdvanceTransactions()->where('transaction_type', CashAdvanceTransactionType::ADD)->sum('amount');
        $subract = $cashAdvance->cashAdvanceTransactions()->where('transaction_type', CashAdvanceTransactionType::SUBRACT)->sum('amount');

        $cashAdvance->amount = $cashAdvanceAmount - $subract;
        $cashAdvance->save();
    }

    public function confirmDeleteCashAdvanceTransaction(CashAdvanceTransaction $cashAdvanceTransaction)
    {
        $this->alert('warning', 'Are you sure?', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Delete cash advance transaction?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteCashAdvanceTransaction',
            'showCancelButton' => true,
            'onDismissed' => '',
            'data' => ['cashAdvanceTransaction' => $cashAdvanceTransaction->id],
        ]);
    }

    public function deleteCashAdvanceTransaction($data)
    {
        try {
            $cashAdvanceTransaction = CashAdvanceTransaction::find($data['data']['cashAdvanceTransaction']);

            if ($cashAdvanceTransaction) {
                $cashAdvance = $cashAdvanceTransaction->cashAdvance;

                if ($cashAdvanceTransaction->transaction_type == CashAdvanceTransactionType::ADD) {
                    $cashAdvance->amount -= $cashAdvanceTransaction->amount;
                } elseif ($cashAdvanceTransaction->transaction_type == CashAdvanceTransactionType::SUBRACT) {
                    $cashAdvance->amount += $cashAdvanceTransaction->amount;
                }

                $payable = $this->getEmployeePayable();

                $payableTransaction = PayableTransaction::where('payable_id', $payable->id)
                    ->where('source_type', CashAdvanceTransaction::class)
                    ->where('source_id', $cashAdvanceTransaction->id)->first();

                if ($payableTransaction) {
                    $deductPayableTransactionAmount = $payableTransaction->amount;
                    $payableTransaction->delete();

                    $payable->balance -= $deductPayableTransactionAmount;
                    $payable->save();
                }

                $cashAdvance->save();
                $cashAdvanceTransaction->delete();

                $this->alert('success', 'Cash Advance Deleted', [
                    'position' => 'center',
                    'timer' => '3000',
                    'toast' => false,
                    'text' => 'The cash advanced has been removed.',
                    'showConfirmButton' => false,
                    'onConfirmed' => '',
                    'showCancelButton' => false,
                    'onDismissed' => '',
                ]);
            } else {
                $this->alert('error', 'Cannot Delete Cash Advance Transaction', [
                    'position' => 'center',
                    'timer' => '4000',
                    'toast' => false,
                    'text' => 'Please check if the cash advance transaction is valid.',
                ]);
            }
        } catch (\Throwable $th) {
            $this->alert('error', 'Cannot Delete Cash Advance Transaction', [
                'position' => 'center',
                'timer' => '4000',
                'toast' => false,
                'text' => 'Please check your internet connection or contact the administrator to help you fix the issue.',
            ]);
        }
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($cashAdvanceId)
    {
        $this->cashAdvanceId = $cashAdvanceId;

        $cashAdvance = CashAdvance::find($this->cashAdvanceId);
        $this->employee_id = $cashAdvance->employee->id;
    }

    public function render()
    {
        $cashAdvance = CashAdvance::find($this->cashAdvanceId);
        $cashAdvanceTransactions = $cashAdvance->cashAdvanceTransactions()->paginate();
        $transactionTypes = CashAdvanceTransactionType::getValues();

        return view('livewire.cash-advances.show', compact('cashAdvance', 'cashAdvanceTransactions', 'transactionTypes'));
    }
}
