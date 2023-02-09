<?php

namespace App\Models;

use App\Models\Presenters\LoanPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use LoanPresenter;
    use HasFactory;

    protected $fillable = [
        'borrower_id',
        'loan_number',
        'amount',
		'total_interest',
		'total_vat',
		'total_amount',
		'terms_type',
		'terms',
		'repayment_frequency',
		'number_of_repayments',
		'confirmed_amortization',
        'net_proceeds',
        'disclosure_received_by'
    ];

    public function borrower()
    {
        return $this->belongsTo(Borrower::class);
    }

    public function collaterals()
    {
        return $this->hasMany(Collateral::class);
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

    public function collectionTransactions()
    {
        return $this->hasMany(CollectionTransaction::class);
    }
}
