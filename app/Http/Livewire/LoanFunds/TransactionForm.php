<?php

namespace App\Http\Livewire\LoanFunds;

use App\Models\Loan;
use App\Models\LoanFund;
use App\Models\LoanFundTransaction;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;
use Illuminate\Support\Facades\DB;

class TransactionForm extends ModalComponent
{
    use LivewireAlert;

    public $loan_fund_id;
    public $loan_id;
    public $loanSearch = '';
    public $type = 'credit';
    public $amount = 0;
    public $description;
    public $loanFunds = [];
    public $loans = [];
    public $selectedLoan = null;
    public $isUpdateTotalAmount = false;

    protected $queryString = [
        'loanSearch' => ['except' => ''],
    ];

    public function mount()
    {
        $this->loanFunds = LoanFund::orderBy('name')->get();
        
        // If loan_id is set, load the selected loan details
        if ($this->loan_id) {
            $this->selectedLoan = Loan::with('borrower.customer')->find($this->loan_id);
        }
    }

    public function updatedLoanSearch()
    {
        if (strlen($this->loanSearch) >= 2) {
            $this->searchLoans();
        } else {
            $this->loans = [];
        }
    }

    public function searchLoans()
    {
        if (empty($this->loanSearch)) {
            $this->loans = [];
            return;
        }

        $this->loans = Loan::whereIn('state', ['Open'])
            ->where(function ($query) {
                $query->where('loan_number', 'like', '%' . $this->loanSearch . '%')
                    ->orWhereHas('borrower.customer', function ($query) {
                        $query->where('name', 'like', '%' . $this->loanSearch . '%');
                    });
            })
            ->with('borrower.customer')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
    }

    public function selectLoan($id)
    {
        $this->loan_id = $id;
        $this->selectedLoan = Loan::with('borrower.customer')->find($id);
        $this->loans = [];
        $this->loanSearch = '';
    }

    public function clearSelectedLoan()
    {
        $this->loan_id = null;
        $this->selectedLoan = null;
        $this->loanSearch = '';
    }

    protected function rules()
    {
        return [
            'loan_fund_id' => 'required|exists:loan_funds,id',
            'loan_id' => 'nullable|exists:loans,id',
            'type' => 'required|in:credit,debit',
            'amount' => 'required|numeric|gt:0',
            'description' => 'required|string|max:255',
        ];
    }

    public function submit()
    {
        $validatedData = $this->validate();

        try {
            DB::transaction(function() use ($validatedData) {
                $loanFund = LoanFund::findOrFail($validatedData['loan_fund_id']);
                
                // For debit transactions, check if sufficient funds are available
                if ($validatedData['type'] == 'debit' && $loanFund->available_amount < $validatedData['amount']) {
                    throw new \Exception('Insufficient funds in the selected loan fund.');
                }
                
                // Update loan fund balance
                if ($validatedData['type'] == 'credit') {
                    $loanFund->available_amount += $validatedData['amount'];
                    if ($this->isUpdateTotalAmount) {
                        $loanFund->total_amount += $validatedData['amount'];
                    }
                } else {
                    $loanFund->available_amount -= $validatedData['amount'];
                    if ($this->isUpdateTotalAmount) {
                        $loanFund->total_amount -= $validatedData['amount'];
                    }
                }
                
                $loanFund->save();
                
                // Create transaction record
                LoanFundTransaction::create([
                    'user_id' => auth()->user()->id,
                    'loan_fund_id' => $validatedData['loan_fund_id'],
                    'loan_id' => $validatedData['loan_id'], // This will be null if no loan is selected
                    'type' => $validatedData['type'],
                    'amount' => $validatedData['amount'],
                    'description' => $validatedData['description'],
                ]);
            });

            $this->closeModalWithEvents([
                'refresh'
            ]);

            $this->alert('success', 'Transaction completed successfully!');
            
        } catch (\Exception $e) {
            $this->alert('error', $e->getMessage());
        }
    }

    public static function modalMaxWidth(): string
    {
        return 'md';
    }

    public function render()
    {
        return view('livewire.loan-funds.transaction-form');
    }
}
