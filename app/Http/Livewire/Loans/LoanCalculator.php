<?php

namespace App\Http\Livewire\Loans;

use App\Enums\RepaymentFrequencyEnum;
use Carbon\Carbon;
use DateInterval;
use DatePeriod;
use DateTime;
use Illuminate\Support\Arr;
use Livewire\Component;
use PDF;

class LoanCalculator extends Component
{
    public $repaymentFrequencies;

    public $principalAmount, $interest, $firstDueDate, $noOfTerms, $terms, $selectedRepaymentFrequency;

    public $totalInterest, $totalVatAmount, $totalAmount, $numberOfRepayments, $amortizationSchedules;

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

    private function getCalculatorAmortizationSchedules($firstDueDate, $principalAmount, $termsType, $terms, $loanInterest, $repaymentFrequency)
    {
        $amortizationScheduleDates = $this->getAmortizationScheduleDates($firstDueDate, $terms, $repaymentFrequency);
        $numberOfRepayments = count($amortizationScheduleDates);

        $runningBalance = $principalAmount;
        $totalInterest = ($principalAmount * ($loanInterest / 100)) * $terms;
        $totalVat = $totalInterest * 0.12; // Tax
        $totalAmount = $principalAmount + $totalInterest + $totalVat;
        $interest = $principalAmount * ($loanInterest / 100);
        $vat = $interest * 0.12; // Tax
        $dueAmount = $principalAmount + $interest + $vat;

        $amortizations = collect();
        if ($repaymentFrequency !== RepaymentFrequencyEnum::MONTHLY) {
            $principal = $principalAmount / $numberOfRepayments;
        } else {
            // Todo: fix computation for daily, weekly, bimonthly
            $principal = $principalAmount / $terms;
        }

        $groupedDateMonths = array();
        foreach ($amortizationScheduleDates as $amortizationScheduleDate) {
            $month = date('Y-m', strtotime($amortizationScheduleDate));
            $groupedDateMonths[$month][] = $amortizationScheduleDate;
        }

        foreach ($groupedDateMonths as $groupedDateMonth) {
            foreach ($groupedDateMonth as $amortizationScheduleDate) {
                $runningBalance = number_format((float)$runningBalance - $principal, 2,  '.', '');

                $finalInterest = $interest / count($amortizationScheduleDates);
                $finalVat = $vat / count($amortizationScheduleDates);
                $finalDueAmount = $dueAmount / count($amortizationScheduleDates);

                $amortizations->push(
                    [
                        "due_date" => Carbon::parse($amortizationScheduleDate)->format('F j, Y'),
                        "principal_amount" => (float) $principal,
                        "interest" => (float) $finalInterest,
                        "vat" => (float) $finalVat,
                        "total_due" => (float) $finalDueAmount,
                        "running_balance" =>  (float) ($runningBalance > 0 ? $runningBalance : 0),
                    ]
                );
            }
        }

        $loanObject = [
            "principalAmount" => $principalAmount,
            "totalInterest" => $totalInterest,
            "totalVatAmount" => $totalVat,
            "totalAmount" => $totalAmount,
            "termsType" => $termsType,
            "terms" => $terms,
            "repaymentFrequency" => $repaymentFrequency,
            "numberOfRepayments" => $numberOfRepayments,
            "amortizations" => $amortizations
        ];

        return $loanObject;
    }

    private function getAmortizationScheduleDates($firstDueDate, $terms, $repaymentFrequency)
    {
        $lasttDueDate = date('Y-m-d', strtotime($firstDueDate . " + $terms months"));

        if ($repaymentFrequency === RepaymentFrequencyEnum::MONTHLY) {
            $schedules = $this->getMonthlyAmortizationDates($terms, $firstDueDate);
        } elseif ($repaymentFrequency === RepaymentFrequencyEnum::BIMONTHLY) {
            $schedules = $this->getBiMonthlyAmortizationDates($terms, $firstDueDate);
        } else {
            $schedules = $this->getAmortizationDates($firstDueDate, $lasttDueDate, $repaymentFrequency);
        }
        return $schedules;
    }

    private function getBiMonthlyAmortizationDates($terms, $firstDueDAte)
    {
        $dueDate = $firstDueDAte;
        $amortizationSchedule = [];
        for ($x = 1; $x <= $terms; $x++) {
            $dueDate = date('Y-m-d', strtotime($dueDate . " + 1 months"));
            $todayStamp = strtotime($dueDate);
            $numOfDays = date('t', $todayStamp);
            $base = strtotime('+' . $numOfDays . ' days', strtotime(date('Y-m-01', $todayStamp)));
            $day15 = date('Y-m-15', $base);
            $day30 = date('Y-m-' . min(date('t', $base), 30), $base);

            $amortizationSchedule[] = $day15;
            $amortizationSchedule[] = $day30;
        }

        return $amortizationSchedule;
    }

    private function getMonthlyAmortizationDates($terms, $firstDueDAte)
    {
        $dueDate = $firstDueDAte;
        $amortizationSchedule = [];

        $amortizationSchedule[] = $dueDate;
        for ($x = 1; $x < $terms; $x++) {
            $dueDate = date('Y-m-d', strtotime($dueDate . " + 1 months"));
            $amortizationSchedule[] = $dueDate;
        }

        return $amortizationSchedule;
    }

    // Function to get all the dates in given range
    private function getAmortizationDates($start, $end, $repaymentFrequency, $format = 'Y-m-d')
    {
        // Declare an empty array
        $array = [];

        switch ($repaymentFrequency) {
            case RepaymentFrequencyEnum::WEEKLY:
                $period = "P1W";
                break;
            default:
                $period = "P1D";
                break;
        }

        // Variable that store the date interval
        // D = Daily
        // W = Weekly
        // M = Monthly
        $interval = new DateInterval($period);

        $realEnd = new DateTime($end);
        $realEnd->add($interval);

        $period = new DatePeriod(new DateTime($start), $interval, $realEnd);

        // Use loop to store date into array
        foreach ($period as $date) {
            $array[] = $date->format($format);
        }

        // Return the array elements
        return $array;
    }

    public function calculatorGenerateAmortizations()
    {
        $principalAmount = $this->principalAmount;
        $loanInterest = $this->interest;
        $firstDueDate = $this->firstDueDate;
        $terms = $this->terms; // Months | Years
        $noOfTerms = ($this->terms == 'Years') ? $this->noOfTerms * 12 : $this->noOfTerms;
        $repaymentFrequency = $this->selectedRepaymentFrequency; //RepaymentFrequencyEnum::WEEKLY; // ENUM: Daily | Weekly | Bimonthly | Monthly

        return $this->getCalculatorAmortizationSchedules($firstDueDate, $principalAmount, $terms, $noOfTerms, $loanInterest, $repaymentFrequency);
    }

    public function generateAmortization()
    {
        $this->validate();
        $calculatedAmortizations = $this->calculatorGenerateAmortizations();
        $this->totalInterest = Arr::get($calculatedAmortizations, 'totalInterest');
        $this->totalVatAmount = Arr::get($calculatedAmortizations, 'totalVatAmount');
        $this->totalAmount = Arr::get($calculatedAmortizations, 'totalAmount');
        $this->numberOfRepayments = Arr::get($calculatedAmortizations, 'numberOfRepayments');
        $this->amortizationSchedules = Arr::get($calculatedAmortizations, 'amortizations');
    }

    public function printAmortizationSchedule()
    {
        return response()->streamDownload(function () {
            $pdf = PDF::loadView('pdf.loan-calculator-amortization', [
                'amortizationSchedules' => $this->amortizationSchedules,
                'numberOfRepayments' => $this->numberOfRepayments,
                'termsType' => $this->terms,
                'principalAmount' => $this->principalAmount,
                'totalAmount' => $this->totalAmount,
                'totalInterest' => $this->totalInterest,
                'totalVatAmount' => $this->totalVatAmount,
                'firstDueDate' => Arr::get($this->amortizationSchedules->first(), 'due_date'),
                'lastDueDate' => Arr::get($this->amortizationSchedules->last(), 'due_date'),
                'amortizationPrincipalAmount' => Arr::get($this->amortizationSchedules->first(), 'principal_amount', 0),
                'amortizationInterestAmount' => Arr::get($this->amortizationSchedules->first(), 'interest', 0),
                'amortizationVatAmount' => Arr::get($this->amortizationSchedules->first(), 'vat', 0),
                'amortizationTotalAmount' => Arr::get($this->amortizationSchedules->first(), 'total_due', 0)
            ])->setPaper('letter');
            echo $pdf->stream();
        }, 'loan-calculator-amortization-schedule.pdf');
    }

    public function mount()
    {
        $this->repaymentFrequencies = RepaymentFrequencyEnum::getValues();
        $this->amortizationSchedules = collect();
    }

    public function render()
    {
        return view('livewire.loans.loan-calculator');
    }
}
