<?php

namespace App\Http\Livewire\Loans;

use App\Enums\RepaymentFrequencyEnum;
use App\Services\Lending\AmortizationScheduleService;
use Illuminate\Support\Arr;
use Livewire\Component;
use Barryvdh\DomPDF\Facade as PDF;

class LoanCalculator extends Component
{
    public $isConfirmedGenerate;
    public $principalAmount;
    public $interest;
    public $firstDueDate;
    public $noOfTerms;
    public $termsType = 'Months'; // Set default value
    public $selectedRepaymentFrequency;
	public $selectInterestMethod;
    public $totalInterestAmount;
    public $totalVatAmount;
    public $totalAmount;
    public $numberOfRepayments;

    public $debugMessage; // Add debug property

    protected $noOfRepayments;

    protected function rules(): array
    {
        return [
            'principalAmount' => ['required', 'numeric', 'gt:0'],
            'interest' => ['required', 'numeric', 'gt:0'],
            'firstDueDate' => ['required', 'date'],
            'noOfTerms' => ['required', 'numeric', 'gt:0'],
            'termsType' => ['required'],
            'selectedRepaymentFrequency' => ['required'],
            'selectInterestMethod' => ['required'],
        ];
    }

    protected function messages()
    {
        return [
            'principalAmount.required' => 'Fill out the principal amount.',
            'interest.required' => 'Fill out the interest.',
            'firstDueDate.required' => 'Fill out the first due date.',
            'noOfTerms.required' => 'Fill out the number of terms.',
            'termsType.required' => 'Fill out the terms.',
            'selectedRepaymentFrequency.required' => 'Fill out the repayment frequency.',
            'selectInterestMethod.required' => 'Fill out the interest method.'
        ];
    }

    protected function getRepaymentFrequencies()
    {
        return RepaymentFrequencyEnum::getValues();
    }

    protected function getAmortizationSchedules()
    {
		
        if (!$this->isConfirmedGenerate) {
            return collect();
        }
		
        // Make sure we have all required values
        if (empty($this->principalAmount) || empty($this->interest) || 
            empty($this->firstDueDate) || empty($this->noOfTerms) || 
            empty($this->termsType) || empty($this->selectedRepaymentFrequency)) {
            $this->debugMessage .= " | Missing required values for calculation";
            return collect();
        }

		
        $amortizationScheduleService = new AmortizationScheduleService();
        $amortizationSchedules = $amortizationScheduleService->generateAmortizationSchedule(
            $this->principalAmount,
            $this->selectInterestMethod,
            $this->interest,
            $this->firstDueDate,
            $this->noOfTerms,
            $this->selectedRepaymentFrequency,
            0 // To do: get vat
        );

        $this->totalInterestAmount = Arr::get($amortizationSchedules, 'totalInterest', 0);
        $this->totalVatAmount = Arr::get($amortizationSchedules, 'totalVat', 0);
        $this->totalAmount = Arr::get($amortizationSchedules, 'totalPayments', 0);
        $this->numberOfRepayments = collect(Arr::get($amortizationSchedules, 'amortizationSchedules', []))->count();

        // Add debug info about the result
        $this->debugMessage .= " | Schedules Generated: " . $this->numberOfRepayments;

        return collect(Arr::get($amortizationSchedules, 'amortizationSchedules', []));
    }

    public function generateAmortization()
    {
        $validatedData = $this->validate();
        $this->isConfirmedGenerate = true;

        // Debug information
        $this->debugMessage = "Processing with: Principal=$this->principalAmount, Interest=$this->interest, Terms=$this->noOfTerms $this->termsType, Frequency=$this->selectedRepaymentFrequency";

        $this->getAmortizationSchedules();
    }

    public function printAmortizationSchedule()
    {
        $amortizationSchedules = $this->getAmortizationSchedules();
        try {
            return response()->streamDownload(function () use ($amortizationSchedules) {
                $pdf = PDF::loadView('pdf.loan-calculator-amortization', [
                    'amortizationSchedules' => $amortizationSchedules,
                    'numberOfRepayments' => $this->numberOfRepayments,
                    'termsType' => $this->termsType,
                    'principalAmount' => $this->principalAmount,
                    'totalAmount' => $this->totalAmount,
                    'totalInterest' => $this->totalInterestAmount,
                    'totalVatAmount' => $this->totalVatAmount,
                    'firstDueDate' => $this->firstDueDate,
                    'lastDueDate' => Arr::get($amortizationSchedules->last(), 'due_date'),
                    'amortizationPrincipalAmount' => Arr::get($amortizationSchedules->first(), 'principal_amount'),
                    'amortizationInterestAmount' => Arr::get($amortizationSchedules->last(), 'interest'),
                    'amortizationVatAmount' => Arr::get($amortizationSchedules->last(), 'vat'),
                    'amortizationTotalAmount' => Arr::get($amortizationSchedules->last(), 'total_due')
                ])->setPaper('letter');
                echo $pdf->stream();
            }, 'loan-calculator-amortization-schedule.pdf');
        } catch (\Exception $e) {
            dd($e);
        }
    }

    public function mount()
    {
        $this->selectedRepaymentFrequency = RepaymentFrequencyEnum::MONTHLY;
        $this->isConfirmedGenerate = false;
        $this->termsType = 'Months'; // Set default value
        $this->selectInterestMethod = 'Flat Rate'; // Set default value
    }

    public function render()
    {
        $repaymentFrequencies = $this->getRepaymentFrequencies();
        $amortizationSchedules = $this->getAmortizationSchedules();
        return view('livewire.loans.loan-calculator', compact(
            'amortizationSchedules',
            'repaymentFrequencies'
        ));
    }
}
