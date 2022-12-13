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
        'amount'
    ];

    public function borrower()
    {
        return $this->belongsTo(Borrower::class);
    }

    public function collaterals()
    {
        return $this->hasMany(Collateral::class);
    }

    public function loanFile()
    {
        return $this->belongsTo(LoanFile::class);
    }

    public function amortizationSchedules()
    {
        return $this->hasMany(AmortizationSchedule::class);
    }

    public function loanApplication()
    {
        return $this->hasOne(BorrowerApplication::class);
    }
}
