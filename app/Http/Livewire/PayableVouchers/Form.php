<?php

namespace App\Http\Livewire\PayableVouchers;

use App\Models\ChartOfAccount;
use App\Models\PayableVoucher;
use App\Models\PayableVoucherTransaction;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Form extends Component
{
    use LivewireAlert;

    public $totalInput;
    public $check_number, $partner_id, $partner_type, $bank_name;
    public $date, $reference, $particulars, $remarks;
    public $account, $account_id, $account_name, $debit, $credit;

    protected $listeners = ['newFieldAdded' => 'initializeSelect2'];

    public function initializeSelect2()
    {
        $this->dispatchBrowserEvent('initialize-select2');
    }

    public function addInput(int $totalInput)
    {
        $this->initializeRowValues($totalInput);
        $this->emit('newFieldAdded', $totalInput);
        $totalInput += 1;
        $this->totalInput = $totalInput;
    }

    protected function initializeRowValues($index)
    {
        $this->account[$index] = null;
        $this->account_id[$index] = null;
        $this->account_name[$index] = null;
        $this->debit[$index] = 0;
        $this->credit[$index] = 0;
    }

    public function removeInput(int $inputNo)
    {
        if ($this->totalInput > 1) {
            unset(
                $this->account[$inputNo],
                $this->account_id[$inputNo],
                $this->account_name[$inputNo],
                $this->debit[$inputNo],
                $this->credit[$inputNo]
            );
            $this->account = array_values($this->account);
            $this->debit = array_values($this->debit);
            $this->credit = array_values($this->credit);
            foreach ($chartOfAccounts = ChartOfAccount::select('id', 'name')
                ->whereIn('id', $this->account)
                ->get() as $inputKey => $chartOfAccount) {
                $this->dispatchBrowserEvent('reset-select', [
                    'inputIndex' => $inputKey,
                    'selectedAccountId' => $chartOfAccount->id,
                    'selectedAccountText' => $chartOfAccount->name
                ]);
            }
            $this->totalInput -= 1;
        } else {
            $this->initializeRowValues(0);
            $this->emit('newFieldAdded', 0);
        }
    }

    protected function rules()
    {
        $rules = [
            'check_number' => ['bail', 'nullable'],
            'partner_id' => ['bail', 'required'],
            'partner_type' => ['bail', 'required'],
            'bank_name' => ['bail', 'required'],
            'date' => ['bail', 'required'],
            'reference' => ['bail', 'required'],
            'particulars' => ['bail', 'required'],
            'debit.*' => ['bail', 'required', 'numeric'],
            'credit.*' => ['bail', 'required', 'numeric'],
        ];

        if (env('ACCOUNTING')) {
            $rules['account.*'] = ['bail', 'required', 'exists:chart_of_accounts,id'];
            $rules['account_id.*'] = ['bail', 'nullable'];
            $rules['account_name.*'] = ['bail', 'nullable'];
        } else {
            $rules['account.*'] = ['bail', 'nullable', 'exists:chart_of_accounts,id'];
            $rules['account_id.*'] = ['bail', 'required'];
            $rules['account_name.*'] = ['bail', 'required'];
        }

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'check_number.required' => 'The check number is required.',
            'partner_id.required' => 'The partner ID is required.',
            'partner_type.required' => 'The partner type is required.',
            'bank_name.required' => 'The bank name is required.',
            'date.required' => 'The date is required.',
            'reference.required' => 'The reference is required.',
            'particulars.required' => 'The particulars are required.',
            'debit.*.required' => 'The debit amount is required.',
            'debit.*.numeric' => 'The debit amount must be a numeric value.',
            'credit.*.required' => 'The credit amount is required.',
            'credit.*.numeric' => 'The credit amount must be a numeric value.',
        ];

        if (env('ACCOUNTING')) {
            $messages['account.*.required'] = 'The account is required.';
            $messages['account.*.exists'] = 'The selected account is invalid.';
            $messages['account_id.*.nullable'] = 'The account ID must be nullable.';
            $messages['account_name.*.nullable'] = 'The account name must be nullable.';
        } else {
            $messages['account.*.nullable'] = 'The account must be nullable.';
            $messages['account.*.exists'] = 'The selected account is invalid.';
            $messages['account_id.*.required'] = 'The account ID is required.';
            $messages['account_name.*.required'] = 'The account name is required.';
        }

        return $messages;
    }

    public function create()
    {
        $this->validate();

        try {
            $creditSum = array_sum($this->credit);
            $debitSum = array_sum($this->debit);

            if ($creditSum === $debitSum) {
                DB::beginTransaction();
                $payableVoucher = new PayableVoucher([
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

                for ($inputNo = 0; $inputNo < $this->totalInput; $inputNo++) {
                    $payableVoucherTransaction = new PayableVoucherTransaction([
                        'payable_voucher_id' => $payableVoucher->id,
                        'chart_of_account_id' => Arr::get($this->account, $inputNo),
                        'account_id' => Arr::get($this->account_id, $inputNo),
                        'account_name' => Arr::get($this->account_name, $inputNo),
                        'credit' => Arr::get($this->credit, $inputNo),
                        'debit' => Arr::get($this->debit, $inputNo),
                        'user_id' => auth()->user()->id
                    ]);
                    $payableVoucherTransaction->save();
                }
                DB::commit();

                $this->alert('success', '', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => 'Payable voucher was successfully created.',
                ]);

                return redirect()->route('payableVouchers.index');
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
            DB::rollBack();
            throw $th;
        }
    }

    public function mount()
    {
        $this->totalInput = 1;
        $this->initializeRowValues(0);
    }

    public function render()
    {
        return view('livewire.payable-vouchers.form');
    }
}
