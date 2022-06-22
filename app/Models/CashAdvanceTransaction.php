<?php

namespace App\Models;

use App\Models\Presenters\CashAdvanceTransactionPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashAdvanceTransaction extends Model
{
    use CashAdvanceTransactionPresenter;
    use HasFactory;

    protected $fillable = [
        'cash_advance_id',
        'payslip_id',
        'transaction_type',
        'amount',
        'date',
        'description'
    ];

    protected $dates = [
        'date'
    ];

    public function cashAdvance()
    {
        return $this->belongsTo(CashAdvance::class);
    }

    public function payslips()
    {
        return $this->belongsToMany(Payslip::class)
            ->withPivot(['amount'])->withTimestamps();
    }
}
