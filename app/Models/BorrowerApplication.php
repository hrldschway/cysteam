<?php

namespace App\Models;

use App\Models\Presenters\BorrowerApplicationPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class BorrowerApplication extends Model
{
    use BorrowerApplicationPresenter;
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'loan_id',
        'requested_amount',
        'is_requirement_submitted',
        'is_requirement_reviewed',
        'is_recommended',
        'recommended_amount',
        'recommendation_message',
        'state',
        'approved_amount',
        'released_date',
        'received_date',
    ];

    /**
     * Local scope for searching customers.
     *
     * @param $query
     * @param string $searchQuery
     * @return void
     */
    public function scopeSearchBorrowerApplications($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->whereHas('loan', function ($query) use ($searchQuery) {
                $query->whereHas('borrower', function ($query) use ($searchQuery) {
                    $query->whereHas('customer', function ($query) use ($searchQuery) {
                        if (!$searchQuery) {
                            $query->whereNull('company')->orWhere('personnel_name', '=', null);
                        } else {
                            $query->where('company', 'LIKE', '%' . $searchQuery . '%')
                                ->orWhere('personnel_name', 'LIKE', '%' . $searchQuery . '%')
                                ->orWhere('name', 'LIKE', '%' . $searchQuery . '%');
                        }
                    });
                });
            });
        });
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function scopeFilterByDate($query, $filter = null)
    {
        switch ($filter) {
            case "today":
                $query->whereDate('created_at', Carbon::now());
                break;
            case "range":
                $query->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end);
                break;
            case "currentMonth":
                $query->whereMonth('created_at', Carbon::now()->month);
                break;
            case "thisYear":
                $query->whereYear('created_at', Carbon::now()->year);
                break;
            default:
                $query->whereMonth('created_at', Carbon::now()->month);
                break;
        }
    }

    /**
     * Calculate the Income-to-Payment Ratio for this borrower application.
     * Higher ratio means better ability to pay.
     *
     * @return float|null
     */
    public function calculateIncomeToPaymentRatio()
    {
        // Ensure we have an approved amount or loan amount
        if (!$this->approved_amount && (!$this->loan || !$this->loan->amount)) {
            return null;
        }
        
        $monthlyPaymentAmount = $this->estimateMonthlyPayment();
        
        if (!$monthlyPaymentAmount || $monthlyPaymentAmount <= 0) {
            return null;
        }
        
        // Get monthly income based on loan type
        $monthlyIncome = $this->getMonthlyIncome();
        
        if (!$monthlyIncome || $monthlyIncome <= 0) {
            return null;
        }
        
        // Calculate ratio (income / payment)
        return $monthlyIncome / $monthlyPaymentAmount;
    }

    /**
     * Estimate monthly payment amount based on loan terms.
     *
     * @return float|null
     */
    private function estimateMonthlyPayment()
    {
        $loan = $this->loan;
        
        if (!$loan) {
            return null;
        }
        
        // Use approved amount if available, otherwise use loan amount
        $loanAmount = $this->approved_amount ?? $loan->amount;
        
        if (!$loanAmount) {
            return null;
        }
        
        // Simple calculation based on loan amount and number of repayments
        if ($loan->number_of_repayments > 0) {
            // Factor in the interest rate if available
            if ($loan->interest_rate > 0) {
                $monthlyRate = $loan->interest_rate / 100 / 12;
                $term = $loan->number_of_repayments;
                
                // Use amortization formula: P * r * (1+r)^n / ((1+r)^n - 1)
                $numerator = $loanAmount * $monthlyRate * pow(1 + $monthlyRate, $term);
                $denominator = pow(1 + $monthlyRate, $term) - 1;
                
                if ($denominator > 0) {
                    return $numerator / $denominator;
                }
            }
            
            // Fallback to simple division for equal payments without interest
            return $loanAmount / $loan->number_of_repayments;
        }
        
        return null;
    }

    /**
     * Get monthly income based on loan type (Salary or SME).
     *
     * @return float|null
     */
    private function getMonthlyIncome()
    {
        $loan = $this->loan;
        
        if (!$loan) {
            return null;
        }
        
        // Check if it's a salary loan
        if ($loan->salaryLoanDetail) {
            return $loan->salaryLoanDetail->monthly_income;
        }
        
        // Check if it's an SME loan
        if ($loan->smeLoanDetail) {
            // Convert annual income to monthly or use net profit
            if ($loan->smeLoanDetail->annual_income > 0) {
                return $loan->smeLoanDetail->annual_income / 12;
            } elseif ($loan->smeLoanDetail->net_profit > 0) {
                return $loan->smeLoanDetail->net_profit / 12;
            }
        }
        
        return null;
    }

    /**
     * Get a descriptive assessment of the Income-to-Payment ratio.
     * 
     * @return array Contains 'description', 'class', 'icon', and 'tooltip' keys
     */
    public function getIncomeToPaymentRatioAssessment()
    {
        $ratio = $this->calculateIncomeToPaymentRatio();
        
        if ($ratio === null) {
            return [
                'description' => 'N/A',
                'class' => 'secondary',
                'icon' => null,
                'tooltip' => 'Income or payment information is not available.'
            ];
        }
        
        // Check for potentially erroneous values (suspiciously high ratios)
        if ($ratio > 20) {
            return [
                'description' => number_format($ratio, 2) . ' (Review)',
                'class' => 'info',
                'icon' => 'la-exclamation-circle',
                'tooltip' => 'This ratio is unusually high and may indicate an error in income or payment data. Please verify the information.'
            ];
        }
        
        // Excellent ratio (very comfortable repayment ability)
        if ($ratio >= 3.5) {
            return [
                'description' => number_format($ratio, 2) . ' (Excellent)',
                'class' => 'success',
                'icon' => 'la-check-circle',
                'tooltip' => 'Excellent ratio. Borrower\'s monthly income is ' . number_format($ratio, 1) . 
                             ' times their expected payment. Very comfortable repayment ability.'
            ];
        }
        
        // Good ratio (comfortable repayment ability)
        if ($ratio >= 2.5) {
            return [
                'description' => number_format($ratio, 2) . ' (Good)',
                'class' => 'success',
                'icon' => 'la-check',
                'tooltip' => 'Good ratio. Borrower\'s monthly income is ' . number_format($ratio, 1) . 
                             ' times their expected payment. Comfortable repayment ability.'
            ];
        }
        
        // Moderate ratio (adequate repayment ability)
        if ($ratio >= 1.5) {
            return [
                'description' => number_format($ratio, 2) . ' (Moderate)',
                'class' => 'warning',
                'icon' => null,
                'tooltip' => 'Moderate ratio. Borrower\'s monthly income is ' . number_format($ratio, 1) . 
                             ' times their expected payment. Adequate but limited financial flexibility.'
            ];
        }
        
        // Poor ratio (high risk of payment difficulties)
        return [
            'description' => number_format($ratio, 2) . ' (Poor)',
            'class' => 'danger',
            'icon' => 'la-exclamation-triangle',
            'tooltip' => 'Poor ratio. Borrower\'s monthly income is only ' . number_format($ratio, 1) . 
                         ' times their expected payment. High risk of payment difficulties.'
        ];
    }

    /**
     * Get the monthly income and payment details for detailed assessment.
     * 
     * @return array|null Contains 'income', 'payment', and 'ratio' keys
     */
    public function getIncomePaymentDetails()
    {
        $monthlyIncome = $this->getMonthlyIncome();
        $monthlyPayment = $this->estimateMonthlyPayment();
        
        if (!$monthlyIncome || !$monthlyPayment) {
            return null;
        }
        
        return [
            'income' => $monthlyIncome,
            'payment' => $monthlyPayment,
            'ratio' => $monthlyIncome / $monthlyPayment
        ];
    }
}
