<?php

namespace App\Http\Livewire\Loans;

use App\Enums\RepaymentFrequencyEnum;
use Illuminate\Support\Arr;
use Livewire\Component;
use PDF;
use App\Services\Lending\AmortizationScheduleService;
use Exception;

class LoanCalculator extends Component
{
    public $repaymentFrequencies;

    public $principalAmount;
    public $interest;
    public $firstDueDate;
    public $noOfTerms;
    public $terms;
    public $termsType;
    public $selectedRepaymentFrequency;
    public $amortizationScheduleDates;

    public $totalInterest;
    public $totalVatAmount;
    public $totalAmount;
    public $numberOfRepayments;
    public $amortizationSchedules = [];

    protected function rules()
    {
        return [
            'principalAmount' => ['required', 'numeric', 'gt:0'],
            'interest' => ['required', 'numeric', 'gt:0'],
            'firstDueDate' => ['required', 'date'],
            'noOfTerms' => ['required', 'numeric', 'gt:0'],
            'terms' => ['required'],
            'selectedRepaymentFrequency' => ['required'],
        ];
    }

    protected function messages()
    {
        return [
            'principalAmount.required' => 'Fill out the principal amount.',
            'interest.required' => 'Fill out the interest.',
            'firstDueDate.required' => 'Fill out the first due date.',
            'noOfTerms.required' => 'Fill out the number of terms.',
            'terms.required' => 'Fill out the terms.',
            'selectedRepaymentFrequency.required' => 'Fill out the repayment frequency.'
        ];
    }

    private function getCalculatorAmortizationSchedules($firstDueDate, $principalAmount, $termsType, $term, $interestRate, $repaymentFrequency)
    {
        $amortizationScheduleService = new AmortizationScheduleService();

        $this->amortizationScheduleDates = $amortizationScheduleService->generateAmortizationSchedule($principalAmount, $interestRate, $firstDueDate, $term, $repaymentFrequency);

        // dd($this->amortizationScheduleDates['amortizationSchedules']);
        $this->firstDueDate = $firstDueDate;
        $this->selectedRepaymentFrequency = $repaymentFrequency;
        $this->interest = $interestRate;
        $this->amortizationSchedules = $this->amortizationScheduleDates['amortizationSchedules'];
        $this->principalAmount = $this->amortizationScheduleDates['principalAmount'];
        $this->totalInterest = $this->amortizationScheduleDates['totalInterest'];
        $this->totalVatAmount = $this->amortizationScheduleDates['totalVat'];
        $this->totalAmount = $this->amortizationScheduleDates['totalPayments'];
        $this->terms = $term;
        $this->numberOfRepayments = count($this->amortizationScheduleDates['amortizationSchedules']);

        $loanObject = [
            "principalAmount" => $this->amortizationScheduleDates['principalAmount'],
            "totalInterest" => $this->amortizationScheduleDates['totalInterest'],
            "totalVatAmount" => $this->amortizationScheduleDates['totalVat'],
            "totalAmount" => $this->amortizationScheduleDates['totalPayments'],
            "termsType" => $termsType,
            "terms" => $term,
            "repaymentFrequency" => $repaymentFrequency,
            "numberOfRepayments" => count($this->amortizationScheduleDates['amortizationSchedules']),
            "amortizations" => $this->amortizationSchedules
        ];

        return $loanObject;
    }

    public function generateAmortization()
    {
        $this->validate();
        $calculatedAmortizations = $this->calculatorGenerateAmortizations();
        $this->totalInterest = Arr::get($calculatedAmortizations, 'totalInterest');
        $this->totalVatAmount = Arr::get($calculatedAmortizations, 'totalVatAmount');
        $this->totalAmount = Arr::get($calculatedAmortizations, 'totalAmount');
        $this->numberOfRepayments = Arr::get($calculatedAmortizations, 'numberOfRepayments');
    }

    public function printAmortizationSchedule()
    {
        try {
            return response()->streamDownload(function () {
                $pdf = PDF::loadView('pdf.loan-calculator-amortization', [
                    'amortizationSchedules' => $this->amortizationSchedules,
                    'numberOfRepayments' => $this->numberOfRepayments,
                    'termsType' => $this->terms,
                    'principalAmount' => $this->principalAmount,
                    'totalAmount' => $this->totalAmount,
                    'totalInterest' => $this->totalInterest,
                    'totalVatAmount' => $this->totalVatAmount,
                    'firstDueDate' => $this->amortizationSchedules[0]['due_date'],
                    'lastDueDate' => $this->amortizationSchedules[count($this->amortizationSchedules) - 1]['due_date'],
                    'amortizationPrincipalAmount' => $this->principalAmount,
                    'amortizationInterestAmount' => $this->totalInterest,
                    'amortizationVatAmount' => $this->totalVatAmount,
                    'amortizationTotalAmount' => $this->amortizationScheduleDates['totalPayments']
                ])->setPaper('letter');
                echo $pdf->stream();
            }, 'loan-calculator-amortization-schedule.pdf');
        } catch(Exception $e) {
            dd($e);
        }

    }

    public function mount()
    {
        $this->repaymentFrequencies = RepaymentFrequencyEnum::getValues();
        $this->amortizationSchedules = collect();
    }

    public function calculatorGenerateAmortizations()
    {
        $principalAmount = $this->principalAmount;
        $loanInterest = $this->interest;
        $firstDueDate = $this->firstDueDate;
        $terms = (float) $this->terms; // Months | Years
        $noOfTerms = (float) $this->noOfTerms; // Months | Years

        $repaymentFrequency = $this->selectedRepaymentFrequency; //RepaymentFrequencyEnum::WEEKLY; // ENUM: Daily | Weekly | Bimonthly | Monthly

        return $this->getCalculatorAmortizationSchedules($firstDueDate, $principalAmount, $terms, $noOfTerms, $loanInterest, $repaymentFrequency);
    }

    public function render()
    {
        return view('livewire.loans.loan-calculator');
    }
}
