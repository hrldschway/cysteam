<?php

namespace App\Http\Livewire\Loans;

use App\Models\Loan;
use App\Models\LoanSetting;
use App\Models\SalaryLoanDetail;
use App\Models\SmeLoanDetail;
use App\Models\Borrower;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class CreateLoanModal extends Component
{
    use LivewireAlert;

    public $showModal = false;
    public $borrowerId;

    // Basic loan details
    public $amount;
    public $terms;
    public $repayment_frequency;
    public $loan_type = null;

    // Salary loan details
    public $employer_name;
    public $job_title;
    public $employment_length;
    public $monthly_income;

    // SME loan details
    public $business_name;
    public $business_address;
    public $annual_income;
    public $net_profit;

    protected $listeners = ['openCreateLoanModal' => 'openModal'];

    protected $rules = [
        'amount' => 'required|numeric|min:1',
        'terms' => 'required|numeric|min:1',
        'repayment_frequency' => 'required',
        'loan_type' => 'required',
        
        // Conditional validation based on loan type
        'employer_name' => 'required_if:loan_type,salary',
        'job_title' => 'required_if:loan_type,salary',
        'employment_length' => 'required_if:loan_type,salary',
        'monthly_income' => 'required_if:loan_type,salary|numeric|nullable',
        
        'business_name' => 'required_if:loan_type,sme',
        'business_address' => 'required_if:loan_type,sme',
        'annual_income' => 'required_if:loan_type,sme|numeric|nullable',
        'net_profit' => 'required_if:loan_type,sme|numeric|nullable',
    ];

    // Prevent automatic updating
    protected $disableBackButtonCache = true;

    // Disable all automatic updates
    protected $updatesQueryString = false;

    public function dehydrate()
    {
        // Stop loading indicators
        if ($this->showModal) {
            $this->dispatchBrowserEvent('stop-loading');
        }
    }

    public function openModal($borrowerId)
    {
        // Simple method without recursive events
        $this->borrowerId = $borrowerId;
        $this->resetForm();
        $this->showModal = true;
        
        // Just dispatch the single event needed
        $this->dispatchBrowserEvent('modal-opened');
    }

    public function forceShowModal()
    {
        // Add a method that can be called from JS if needed
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function resetForm()
    {
        $this->reset([
            'amount', 'terms', 'repayment_frequency', 'loan_type',
            'employer_name', 'job_title', 'employment_length', 'monthly_income',
            'business_name', 'business_address', 'annual_income', 'net_profit'
        ]);
    }

    public function saveLoan()
    {
        $this->validate();

        try {
            // Get borrower name safely for PHP 7.x compatibility
            $borrower = Borrower::find($this->borrowerId);
            $borrowerName = $borrower ? $borrower->name : 'Borrower';
            
            // Create basic loan
            $loan = Loan::create([
                'borrower_id' => $this->borrowerId,
                'loan_number' => null,
                'amount' => $this->amount,
                'balance' => $this->amount,
                'terms' => $this->terms,
                'repayment_frequency' => $this->repayment_frequency,
                'loan_type' => $this->loan_type,
                'state' => 'Processing', // Initial state
                'disclosure_received_by' => $borrowerName,
            ]);

            // Create loan settings
            LoanSetting::create([
                'loan_id' => $loan->id,
                'is_automated_penalty' => 1,
                'penalty_percentage' => 1,
            ]);

            // Save additional details based on loan type
            if ($this->loan_type === 'salary') {
                SalaryLoanDetail::create([
                    'loan_id' => $loan->id,
                    'employer_name' => $this->employer_name,
                    'job_title' => $this->job_title,
                    'employment_length' => $this->employment_length,
                    'monthly_income' => $this->monthly_income,
                ]);
            } else if ($this->loan_type === 'sme') {
                SmeLoanDetail::create([
                    'loan_id' => $loan->id,
                    'business_name' => $this->business_name,
                    'business_address' => $this->business_address,
                    'annual_income' => $this->annual_income,
                    'net_profit' => $this->net_profit,
                ]);
            }

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Loan has been created successfully.',
            ]);

            $this->closeModal();
            $this->emit('refresh');
        } catch (\Exception $e) {
            $this->alert('error', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Error creating loan: ' . $e->getMessage(),
            ]);
        }
    }

    public function render()
    {
        return view('livewire.loans.create-loan-modal');
    }
}
