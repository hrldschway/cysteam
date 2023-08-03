<?php

namespace App\Http\Livewire\PayableVouchers;

use App\Models\ChartOfAccount;
use App\Models\PayableVoucher;
use App\Models\PayableVoucherTransaction;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Form extends Component
{
    use LivewireAlert;

    public $payableVoucherId, $payableVoucherTransactionIds;
    public $check_number, $partner_id, $partner_name, $partner_type, $bank_name;
    public $date, $reference, $particulars, $remarks;
    public $payableVoucherTransactions = [];

    protected function rules()
    {
        return [
            'check_number' => ['bail', 'nullable'],
            'partner_id' => ['bail', 'required'],
            'partner_type' => ['bail', 'required'],
            'bank_name' => ['bail', 'required'],
            'date' => ['bail', 'required'],
            'reference' => ['bail', 'required'],
            'particulars' => ['bail', 'required'],
            'payableVoucherTransactions.*.account' => ['bail', Rule::requiredIf(env('ACCOUNTING') ? true : false), 'exists:chart_of_accounts,id'],
            'payableVoucherTransactions.*.account_id' => ['bail', Rule::requiredIf(!env('ACCOUNTING') ? true : false)],
            'payableVoucherTransactions.*.account_name' => ['bail', Rule::requiredIf(!env('ACCOUNTING') ? true : false)],
            'payableVoucherTransactions.*.debit' => ['bail', 'required', 'numeric'],
            'payableVoucherTransactions.*.credit' => ['bail', 'required', 'numeric']
        ];
    }

    public function messages()
    {
        return [
            'check_number.required' => 'The check number is required.',
            'partner_id.required' => 'The partner is required.',
            'partner_type.required' => 'The partner type is required.',
            'bank_name.required' => 'The bank name is required.',
            'date.required' => 'The date is required.',
            'reference.required' => 'The reference is required.',
            'particulars.required' => 'The particulars are required.',
            'payableVoucherTransactions.*.account.required' => 'Select an account.',
            'payableVoucherTransactions.*.account.exists' => 'Select a valid account.',
            'payableVoucherTransactions.*.account_id.required' => 'Provide the account ID.',
            'payableVoucherTransactions.*.account_name.required' => 'Provide the account name.',
            'payableVoucherTransactions.*.debit.required' => 'Provide the debit amount.',
            'payableVoucherTransactions.*.debit.numeric' => 'Provide a valid debit amount.',
            'payableVoucherTransactions.*.credit.required' => 'Provide the credit amount.',
            'payableVoucherTransactions.*.credit.numeric' => 'Provide a valid credit amount.'
        ];
    }

    protected function initializePayableVoucherDetails()
    {
        if ($payableVoucher = PayableVoucher::find($this->payableVoucherId)) {
            $this->check_number = $payableVoucher->check_number;
            $this->partner_id = $payableVoucher->partner_id;
            $this->partner_name = $payableVoucher->partner_name;
            $this->partner_type = $payableVoucher->partner_type;
            $this->bank_name = $payableVoucher->bank_name;
            $this->date = $payableVoucher->date;
            $this->reference = $payableVoucher->reference;
            $this->particulars = $payableVoucher->particulars;
            $this->remarks = $payableVoucher->remarks;
        }
    }

    protected function initializePayableVoucherTransactions()
    {
        $payableVoucherTransactions = PayableVoucherTransaction::where(
            'payable_voucher_id',
            $this->payableVoucherId
        )->get();
        if ($payableVoucherTransactions->isNotEmpty()) {
            foreach ($payableVoucherTransactions as $payableVoucherTransaction) {
                $this->payableVoucherTransactions[] = [
                    'id' => $payableVoucherTransaction->id,
                    'account' => $payableVoucherTransaction->chart_of_account_id,
                    'account_id' => $payableVoucherTransaction->account_id,
                    'account_name' => $payableVoucherTransaction->account_name,
                    'debit' => $payableVoucherTransaction->debit,
                    'credit' => $payableVoucherTransaction->credit
                ];
            }
        } else {
            $this->payableVoucherTransactions = [];
            $this->payableVoucherTransactions[] = [
                'id' => null,
                'account' => null,
                'account_id' => null,
                'account_name' => null,
                'debit' => null,
                'credit' => null
            ];
        }
    }

    protected function savePayableVoucherTransactions(PayableVoucher $payableVoucher)
    {
        $removeDeletedPayableVoucherTransactions = PayableVoucherTransaction::whereNotIn(
            'id',
            collect($this->payableVoucherTransactions)->pluck('id')->filter()->all()
        )->where('payable_voucher_id', $payableVoucher->id)
            ->delete();

        foreach ($this->payableVoucherTransactions as $payableVoucherTransaction) {
            $payableVoucherTransactionModel = PayableVoucherTransaction::firstOrNew([
                'id' => Arr::get($payableVoucherTransaction, 'id')
            ]);
            $payableVoucherTransactionModel->fill([
                'payable_voucher_id' => $payableVoucher->id,
                'chart_of_account_id' => Arr::get($payableVoucherTransaction, 'account'),
                'account_id' => Arr::get($payableVoucherTransaction, 'account_id'),
                'account_name' => Arr::get($payableVoucherTransaction, 'account_name'),
                'credit' => Arr::get($payableVoucherTransaction, 'credit'),
                'debit' => Arr::get($payableVoucherTransaction, 'debit'),
                'user_id' => auth()->user()->id
            ]);
            $payableVoucherTransactionModel->save();
        }
    }

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public static function destroyOnClose(): bool
    {
        return true;
    }

    public function initializeChartOfAccountSelect()
    {
        foreach (collect($this->payableVoucherTransactions)->pluck('account') as $index => $chartOfAccountId) {
            $chartOfAccount = ChartOfAccount::select('id', 'name')
                ->where('id', $chartOfAccountId)->first()
                ?? new ChartOfAccount([
                    'id' => null,
                    'name' => null
                ]);
            $this->dispatchBrowserEvent('render-account-select', [
                'inputIndex' => $index,
                'selectedAccountId' => $chartOfAccount->id,
                'selectedAccountText' => $chartOfAccount->name
            ]);
        }
    }

    public function initializeSelect2()
    {
        $this->dispatchBrowserEvent('initialize-select2');
    }

    public function addInput()
    {
        $this->payableVoucherTransactions[] = [
            'id' => null,
            'account' => null,
            'account_id' => null,
            'account_name' => null,
            'debit' => null,
            'credit' => null
        ];
        $this->dispatchBrowserEvent('render-account-select', [
            'inputIndex' => array_key_last($this->payableVoucherTransactions)
        ]);
    }

    public function removeInput(int $index)
    {
        if (count($this->payableVoucherTransactions) > 1) {
            unset($this->payableVoucherTransactions[$index]);
            $this->payableVoucherTransactions = array_values($this->payableVoucherTransactions);
        } else {
            $this->payableVoucherTransactions = [];
            $this->addInput();
        }
        $this->initializeChartOfAccountSelect();
    }

    public function create()
    {
        $this->validate();

        try {
            $creditSum = collect($this->payableVoucherTransactions)->pluck('credit')->sum();
            $debitSum = collect($this->payableVoucherTransactions)->pluck('debit')->sum();

            if ($creditSum === $debitSum) {
                DB::beginTransaction();
                $payableVoucher = PayableVoucher::firstOrNew([
                    'id' => $this->payableVoucherId
                ]);
                $payableVoucher->fill([
                    'check_number' => $this->check_number,
                    'partner_id' => $this->partner_id,
                    'partner_type' => 'App\\Models\\' . $this->partner_type,
                    'bank_name' => $this->bank_name,
                    'date' => Carbon::parse($this->date)->format('Y-m-d'),
                    'reference' => $this->reference,
                    'particulars' => $this->particulars,
                    'remarks' => $this->remarks,
                    'total_debit' => $debitSum,
                    'total_credit' => $creditSum,
                    'user_id' => auth()->user()->id
                ]);
                $payableVoucher->save();

                $this->savePayableVoucherTransactions($payableVoucher);

                DB::commit();

                $this->flash(
                    'success',
                    'Payable voucher was successfully '
                        . ($this->payableVoucherId ? 'updated' : 'created') . '.',
                    [],
                    route('payableVouchers.index')
                );
            } else {
                $this->alert('error', '', [
                    'position' => 'center',
                    'timer' => null,
                    'toast' => false,
                    'confirmButtonText' => 'Ok',
                    'showConfirmButton' => true,
                    'text' => 'The sum of the \'debit\' values and the sum of the \'credit\' values must be equal to ensure balance.',
                ]);
            }
        } catch (\Throwable $th) {
            dump($th);
            DB::rollBack();
            throw $th;
        }
    }

    public function mount($payableVoucherId = null)
    {
        $this->payableVoucherId = $payableVoucherId;
        $this->initializePayableVoucherDetails();
        $this->initializePayableVoucherTransactions();
    }

    public function render()
    {
        return view('livewire.payable-vouchers.form');
    }
}
