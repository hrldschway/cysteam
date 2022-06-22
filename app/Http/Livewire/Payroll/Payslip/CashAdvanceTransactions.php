<?php

namespace App\Http\Livewire\Payroll\Payslip;

use App\Models\CashAdvanceTransaction;
use App\Models\Payslip;
use Illuminate\Support\Facades\DB;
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
    public $search, $selectedCashAdvanceTransactionText;

    protected function rules()
    {
        return [
            'amount' => ['required', 'gt:0', function ($attribute, $value, $fail) {
                $cashAdvanceTransaction = CashAdvanceTransaction::select('id', 'amount')
                    ->where('id', $this->cashAdvanceTransactionId)->first();

                if ($cashAdvanceTransaction) {
                    $paidAmount = DB::table('cash_advance_transaction_payslip')->selectRaw('SUM(amount) as amount')
                        ->where('cash_advance_transaction_id', $this->cashAdvanceTransactionId)
                        ->where('payslip_id', '!=', $this->payslipId)
                        ->sum('amount');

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
                $cashAdvanceTransaction = CashAdvanceTransaction::select('id', 'amount')
                    ->where('id', $this->cashAdvanceTransactionId)->first();
                $paidAmount = DB::table('cash_advance_transaction_payslip')->selectRaw('SUM(amount) as amount')
                    ->where('cash_advance_transaction_id', $this->cashAdvanceTransactionId)
                    ->where('payslip_id', '!=', $this->payslipId)
                    ->sum('amount');
                $remainingAmount = $cashAdvanceTransaction->amount - $paidAmount;

                if ($remainingAmount <= 0) {
                    $fail('The selected cash advance transaction has been fully paid.');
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

    protected function getListeners()
    {
        return [
            'detachCashAdvanceTransaction'
        ];
    }

    protected function getCashAdvanceId()
    {
        return object_get(CashAdvanceTransaction::find($this->cashAdvanceTransactionId), 'cash_advance_id', null);
    }

    protected function getSelectedCashAdvanceTransactionText()
    {
        $cashAdvanceTransaction = CashAdvanceTransaction::selectRaw("CONCAT(IFNULL(description, ''), IF(amount IS NULL, '',CONCAT(' (', amount , ')'))) as text")
            ->where('id', $this->cashAdvanceTransactionId)->first();
        return object_get($cashAdvanceTransaction, 'text', null);
    }

    protected function getPayslip()
    {
        return Payslip::find($this->payslipId);
    }

    protected function getRemainingCashAdvanceTransactionAmount()
    {
        $payslip = $this->getPayslip();
        $cashAdvanceTransaction = CashAdvanceTransaction::select('id', 'amount')
            ->where('id', $this->cashAdvanceTransactionId)->first();
        $paidAmount = DB::table('cash_advance_transaction_payslip')->selectRaw('SUM(amount) as amount')
            ->where('cash_advance_transaction_id', $this->cashAdvanceTransactionId)
            ->where('payslip_id', '!=', $payslip->id)
            ->sum('amount');
        return $cashAdvanceTransaction ? $cashAdvanceTransaction->amount - $paidAmount : 0;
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
        $this->dispatchBrowserEvent('show-cash-advance-transaction-select');
        $this->showAttachCashAdvanceTransaction = true;
    }

    public function openEditCashAdvanceTransactionModal(CashAdvanceTransaction $cashAdvanceTransaction)
    {
        $selectedCashAdvanceTransaction = DB::table('cash_advance_transaction_payslip')
            ->where('cash_advance_transaction_id', $cashAdvanceTransaction->id)
            ->where('payslip_id', $this->payslipId)->first();

        $this->resetForm();
        $this->cashAdvanceTransactionId = $cashAdvanceTransaction->id;
        $this->amount = object_get($selectedCashAdvanceTransaction, 'amount', null);
        $this->dispatchBrowserEvent('show-cash-advance-transaction-select');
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
            $originalAmount = $selectedCashAdvanceTransaction->pivot->amount;
            $selectedCashAdvanceTransaction->pivot->amount = $this->amount;
            $selectedCashAdvanceTransaction->pivot->save();

            if ($originalAmount < $this->amount) {
                $payslip->total_deductions += $this->amount - $originalAmount;
            } else {
                $payslip->total_deductions -= $originalAmount - $this->amount;
            }
            $payslip->amount = $payslip->salary - $payslip->total_deductions;
            $payslip->save();
        } else {
            $payslip->cashAdvanceTransactions()->attach($this->cashAdvanceTransactionId, ['amount' => $this->amount]);
            $payslip->total_deductions += $this->amount;
            $payslip->amount = $payslip->salary - $payslip->total_deductions;
            $payslip->save();
        }

        $this->alert('success', 'Cash Advance Transaction Attached', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The cash advance transaction has been attached to payslip.',
        ]);

        $this->emitUp('refreshPayslip');
        $this->resetForm();
        $this->emit('reset-select-options');
        $this->showAttachCashAdvanceTransaction = false;
    }

    public function confirmDeleteAttachCashAdvanceTransaction(CashAdvanceTransaction $cashAdvanceTransaction)
    {
        $this->alert('warning', 'Are you sure?', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Do you want to detach the cash advance transaction?',
            'showConfirmButton' => true,
            'onConfirmed' => 'detachCashAdvanceTransaction',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Yes',
            'data' => ['cashAdvanceTransaction' => $cashAdvanceTransaction->id],
        ]);
    }

    public function detachCashAdvanceTransaction($data)
    {
        try {
            $hasCashAdvanceTransaction = CashAdvanceTransaction::where('id', $data['data']['cashAdvanceTransaction'])->exists();

            if ($hasCashAdvanceTransaction) {
                $payslip = $this->getPayslip();
                $cashAdvanceTransaction = DB::table('cash_advance_transaction_payslip')->select('amount')
                    ->where('payslip_id', $payslip->id)
                    ->where('cash_advance_transaction_id', $data['data']['cashAdvanceTransaction'])
                    ->first();

                $payslip->cashAdvanceTransactions()->detach($data['data']['cashAdvanceTransaction']);
                $payslip->total_deductions -= object_get($cashAdvanceTransaction, 'amount', 0);
                $payslip->amount = $payslip->salary - $payslip->total_deductions;
                $payslip->save();

                $this->emitUp('refreshPayslip');

                $this->alert('success', 'Cash Advance Detached', [
                    'position' => 'center',
                    'timer' => '3000',
                    'toast' => false,
                    'text' => 'The cash advance transaction has been detached.',
                    'showConfirmButton' => false,
                    'onConfirmed' => '',
                    'showCancelButton' => false,
                    'onDismissed' => '',
                ]);
            } else {
                $this->alert('error', 'Cannot Detach Cash Advance Transaction', [
                    'position' => 'center',
                    'timer' => '4000',
                    'toast' => false,
                    'text' => 'The cash advance transaction is not attach to the payslip.',
                ]);
            }
        } catch (\Throwable $th) {
            $this->alert('error', 'Cannot Detach Cash Advance Transaction', [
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

    public function mount($payslipId)
    {
        $this->payslipId = $payslipId;
    }

    public function render()
    {
        $this->selectedCashAdvanceTransactionText = $this->getSelectedCashAdvanceTransactionText();
        $cashAdvanceId = $this->getCashAdvanceId();
        $remainingAmount = $this->getRemainingCashAdvanceTransactionAmount();
        $payslip = $this->getPayslip();
        $cashAdvanceTransactions = $this->getCashAdvanceTransactions();
        return view('livewire.payroll.payslip.cash-advance-transactions', compact(
            'cashAdvanceId',
            'payslip',
            'remainingAmount',
            'cashAdvanceTransactions'
        ));
    }
}
