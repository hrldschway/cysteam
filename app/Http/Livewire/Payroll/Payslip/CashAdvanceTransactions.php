<?php

namespace App\Http\Livewire\Payroll\Payslip;

use App\Models\CashAdvanceTransaction;
use App\Models\Payslip;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class CashAdvanceTransactions extends Component
{
    use LivewireAlert;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $payslipId;
    public $showAttachCashAdvanceTransaction = false;
    public $amount, $cashAdvanceTransactionId;
    public $search;

    protected function rules()
    {
        return [
            'amount' => ['required', 'gt:0', function ($attribute, $value, $fail) {
                $cashAdvanceTransaction = CashAdvanceTransaction::find($this->cashAdvanceTransactionId);
                $payslip = $this->getPayslip();

                if ($cashAdvanceTransaction) {
                    $paidAmount = $cashAdvanceTransaction->payslips()->select('payslips.id')
                        ->where('payslips.id', '!=', $payslip->id)
                        ->get()->sum('pivot.amount');
                    $remainingAmount = $cashAdvanceTransaction->amount - $paidAmount;

                    $hasExceedAmount = $remainingAmount - $value < 0 ? true : false;

                    if ($remainingAmount <= 0) {
                        $fail('The selected cash advance transaction has been fully paid.');
                    }
                    if ($hasExceedAmount) {
                        $fail('The entered amount exceeded the remaining amount to be paid for cash advance transaction.');
                    }
                } else {
                    $fail('Please select a cash advance transaction first.');
                }
            }],
            'cashAdvanceTransactionId' => ['required', 'exists:cash_advance_transactions,id', function ($attribute, $value, $fail) {
                $payslip = $this->getPayslip();
                $cashAdvanceTransaction = CashAdvanceTransaction::find($value);
                if ($cashAdvanceTransaction) {
                    $paidAmount = $cashAdvanceTransaction->payslips()->select('payslips.id')
                        ->where('payslips.id', '!=', $payslip->id)
                        ->get()->sum('pivot.amount');
                    $remainingAmount = $cashAdvanceTransaction->amount - $paidAmount;
                    if ($remainingAmount <= 0) {
                        $fail('The selected cash advance transaction has been fully paid.');
                    }
                }
            }],
        ];
    }

    protected function resetForm()
    {
        $this->reset(['amount', 'cashAdvanceTransactionId']);
    }

    protected function messages()
    {
        return [
            'amount.required' => 'Please provide the amount.',
            'amount.gt' => 'Please provide the amount.'
        ];
    }

    protected function getPayslip()
    {
        return Payslip::find($this->payslipId);
    }

    protected function getRemainingCashAdvanceTransactionAmount()
    {
        $payslip = $this->getPayslip();
        $cashAdvanceTransaction = CashAdvanceTransaction::find($this->cashAdvanceTransactionId);
        if ($cashAdvanceTransaction) {
            $paidAmount = $cashAdvanceTransaction->payslips()->select('payslips.id')
                ->where('payslips.id', '!=', $payslip->id)
                ->get()->sum('pivot.amount');

            return object_get($cashAdvanceTransaction, 'amount', 0) - $paidAmount;
        }

        return 0;
    }

    protected function getCashAdvanceTransactions()
    {
        $payslip = $this->getPayslip();

        $cashAdvanceTransactions = $payslip->cashAdvanceTransactions()
            ->select('cash_advance_transactions.id', 'cash_advance_transactions.date');
        if ($this->search) {
            $cashAdvanceTransactions = $cashAdvanceTransactions->where('amount', 'LIKE', '%' . $this->search . '%');
        }
        return $cashAdvanceTransactions->paginate();
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function openAttachCashAdvanceTransactionModal()
    {
        $this->resetForm();
        $this->showAttachCashAdvanceTransaction = true;
    }

    public function closeAttachCashAdvanceTransactionModal()
    {
        $this->resetForm();
        $this->emit('reset-select-options');
        $this->showAttachCashAdvanceTransaction = false;
    }

    public function attachCashAdvanceTransaction()
    {
        $this->validate();

        $payslip = $this->getPayslip();

        $selectedCashAdvanceTransaction = $payslip->cashAdvanceTransactions()
            ->where('cash_advance_transactions.id', $this->cashAdvanceTransactionId)->first();

        if ($selectedCashAdvanceTransaction) {
            $selectedCashAdvanceTransaction->pivot->amount = $this->amount;
            $selectedCashAdvanceTransaction->pivot->save();
        } else {
            $payslip->cashAdvanceTransactions()->attach($this->cashAdvanceTransactionId, ['amount' => $this->amount]);
        }

        $this->alert('success', 'Cash Advance Transaction Attached', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The cash advance transaction has been attached to payslip.',
        ]);

        $this->resetForm();
        $this->emit('reset-select-options');
        $this->showAttachCashAdvanceTransaction = false;
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($payslipId)
    {
        $this->payslipId = $payslipId;
    }

    public function render()
    {
        $remainingAmount = $this->getRemainingCashAdvanceTransactionAmount();
        $payslip = $this->getPayslip();
        $cashAdvanceTransactions = $this->getCashAdvanceTransactions();
        return view('livewire.payroll.payslip.cash-advance-transactions', compact('payslip', 'remainingAmount', 'cashAdvanceTransactions'));
    }
}
