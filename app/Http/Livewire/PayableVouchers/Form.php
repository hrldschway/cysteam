<?php

namespace App\Http\Livewire\PayableVouchers;

use App\Models\PayableVoucher;
use App\Models\PayableVoucherTransaction;
use App\Services\Accounting\AccountingTransactionService;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Form extends Component
{
    use LivewireAlert;

    public $index = 1;
    public $inputs = [];
    public $check_number, $partner_id, $partner_type, $bank_name,
        $date, $reference, $particulars, $remarks;
    public $account, $account_id, $account_name, $debit, $credit;

	protected $listeners = ['newFieldAdded' => 'initializeSelect2'];

    public function initializeSelect2()
    {
        $this->dispatchBrowserEvent('initialize-select2');
    }

	public function mount()
	{
		$this->inputs[] = 1;
        $this->initializeRowValues(1);
	}

    public function add($index)
    {
        $index = $index + 1;
        $this->index = $index;
        array_push($this->inputs, $index);
        $this->initializeRowValues($index);
		$this->emit('newFieldAdded', $index);
    }

    protected function initializeRowValues($index)
    {
        $this->debit[$index] = 0;
        $this->credit[$index] = 0;
    }

    public function remove($index)
    {
        unset($this->inputs[$index]);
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

        $data = [];

        $data['check_number'] = $this->check_number;
        $data['partner_id'] = $this->partner_id;
        $data['partner_type'] = $this->partner_type;
        $data['bank_name'] = $this->bank_name;
        $data['date'] = $this->date;
        $data['reference'] = $this->reference;
        $data['particulars'] = $this->particulars;
        $data['remarks'] = $this->remarks;

        $rows = [];
        foreach ($this->inputs as $key => $value) {
            $row = [];
            if (env('ACCOUNTING')) {
                $row['account'] = intval($this->account[$key + 1]);
            } else {
                $row['account_id'] = $this->account_id[$key + 1];
                $row['account_name'] = $this->account_name[$key + 1];
            }
            $row['debit'] = $this->debit[$key + 1];
            $row['credit'] = $this->credit[$key + 1];

            $rows[] = $row;
        }
        $data['rows'] = $rows;

        $debitSum = array_sum(array_column($rows, 'debit'));
        $creditSum = array_sum(array_column($rows, 'credit'));

        if ($debitSum == $creditSum) {
            $payableVoucher = new PayableVoucher();
            $payableVoucher->check_number = $data['check_number'];
            $payableVoucher->partner_id = $data['partner_id'];
            $payableVoucher->partner_type = 'App\Models\\' . $data['partner_type'];
            $payableVoucher->bank_name = $data['bank_name'];
            $payableVoucher->date = Carbon::parse($data['date'])->format('Y-m-d');
            $payableVoucher->reference = $data['reference'];
            $payableVoucher->particulars = $data['particulars'];
            $payableVoucher->remarks = $data['remarks'];
            $payableVoucher->total_debit = $debitSum;
            $payableVoucher->total_credit = $creditSum;
            $payableVoucher->user_id = auth()->user()->id;
            $payableVoucher->save();

            foreach ($data['rows'] as $row) {
                $payableVoucherTransaction = new PayableVoucherTransaction();
                $payableVoucherTransaction->payable_voucher_id = $payableVoucher->id;
                $payableVoucherTransaction->chart_of_account_id = isset($row['account']) ? $row['account'] : null;
                $payableVoucherTransaction->account_id = isset($row['account_id']) ? $row['account_id'] : null;
                $payableVoucherTransaction->account_name = isset($row['account_name']) ? $row['account_name'] : null;
                $payableVoucherTransaction->debit = $row['debit'];
                $payableVoucherTransaction->credit = $row['credit'];
                $payableVoucherTransaction->user_id = auth()->user()->id;
                $payableVoucherTransaction->save();
            }
            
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
    }

    public function render()
    {
        return view('livewire.payable-vouchers.form');
    }
}
