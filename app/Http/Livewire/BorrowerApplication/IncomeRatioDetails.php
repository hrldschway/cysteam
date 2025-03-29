<?php

namespace App\Http\Livewire\BorrowerApplication;

use App\Models\BorrowerApplication;
use LivewireUI\Modal\ModalComponent;

class IncomeRatioDetails extends ModalComponent
{
    public $borrowerApplicationId;
    public $borrowerApplication;
    public $incomeDetails;
    public $ratioAssessment;
    
    public function mount($borrowerApplicationId)
    {
        $this->borrowerApplicationId = $borrowerApplicationId;
        $this->borrowerApplication = BorrowerApplication::with(['loan.borrower.customer', 'loan.salaryLoanDetail', 'loan.smeLoanDetail'])
            ->findOrFail($borrowerApplicationId);
            
        $this->incomeDetails = $this->borrowerApplication->getIncomePaymentDetails();
        $this->ratioAssessment = $this->borrowerApplication->getIncomeToPaymentRatioAssessment();
    }
    
    public static function modalMaxWidth(): string
    {
        return '4xl'; // Changed from 'md' to '3xl' for a much wider modal
    }

    public function render()
    {
        return view('livewire.borrower-application.income-ratio-details');
    }
}
