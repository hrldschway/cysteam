<?php

namespace App\Models;

use App\Models\Presenters\LoanPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Loan extends Model
{
    use LoanPresenter;
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'borrower_id',
        'loan_number',
        'amount',
        'balance',
        'total_interest',
        'total_vat',
        'total_amount',
        'terms_type',
        'terms',
        'repayment_frequency',
        'number_of_repayments',
        'confirmed_amortization',
        'net_proceeds',
        'disclosure_received_by',
        'state',
        'interest_rate',
        'interest_method',
        'loan_type'
    ];

    public function borrower()
    {
        return $this->belongsTo(Borrower::class);
    }

    public function collaterals()
    {
        return $this->hasMany(Collateral::class);
    }

    public function loanGuarantors()
    {
        return $this->hasMany(LoanGuarantor::class);
    }

    public function files()
    {
        return $this->morphMany(File::class, 'file');
    }

    public function loanFiles()
    {
        return $this->hasMany(LoanFile::class);
    }

    public function amortizationSchedules()
    {
        return $this->hasMany(AmortizationSchedule::class);
    }

    public function loanApplication()
    {
        return $this->hasOne(BorrowerApplication::class);
    }

    public function loanDeductions()
    {
        return $this->hasMany(LoanDeduction::class);
    }

    public function loanPenalties()
    {
        return $this->hasMany(LoanPenalty::class);
    }

    public function loanSetting()
    {
        return $this->hasOne(LoanSetting::class);
    }

    public function loanPromissoryNote()
    {
        return $this->hasOne(LoanPromissoryNote::class);
    }

    public function collectionTransactions()
    {
        return $this->hasMany(CollectionTransaction::class);
    }

    public function salaryLoanDetail()
    {
        return $this->hasOne(SalaryLoanDetail::class);
    }

    public function smeLoanDetail()
    {
        return $this->hasOne(SmeLoanDetail::class);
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

    public function receiptLoanBalances()
    {
        return $this->hasMany(ReceiptLoanBalance::class, 'loan_id');
    }

    public function loanFundTransaction()
    {
        return $this->belongsTo(LoanFundTransaction::class);
    }
}
