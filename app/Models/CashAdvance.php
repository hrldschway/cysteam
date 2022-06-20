<?php

namespace App\Models;

use App\Models\Presenters\CashAdvancePresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashAdvance extends Model
{
    use CashAdvancePresenter;
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'amount'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function cashAdvanceTransactions()
    {
        return $this->hasMany(CashAdvanceTransaction::class);
    }
}
