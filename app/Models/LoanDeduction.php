<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class LoanDeduction extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'loan_deduction';

    protected $fillable = [
        'loan_id',
        'loan_deduction_type',
        'description',
        'amount'
    ];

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
}
