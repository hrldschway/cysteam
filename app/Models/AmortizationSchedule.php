<?php

namespace App\Models;

use App\Models\Presenters\AmortizationSchedulePresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class AmortizationSchedule extends Model
{
    use AmortizationSchedulePresenter;
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'loan_id',
        'year',
        'month',
        'due_date',
        'principal_amount',
        'interest',
        'vat',
		'latest_principal',
        'latest_interest',
        'latest_vat',
        'total_payment',
        'running_balance',
        'is_manual'
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function scopeFilterByDate($query, $filter = null)
    {
        switch ($filter) {
            case "today":
                $query->whereDate('due_date', Carbon::now());
                break;
            case "range":
                $query->whereDate('due_date', '>=', request()->start)
                    ->whereDate('due_date', '<=', request()->end);
                break;
            case "currentMonth":
                $query->whereMonth('due_date', Carbon::now()->month);
                break;
            case "thisYear":
                $query->whereYear('due_date', Carbon::now()->year);
                break;
            default:
                $query->whereMonth('due_date', Carbon::now()->month);
                break;
        }
    }

    public function collectionTransactions()
    {
        return $this->hasMany(CollectionTransaction::class);
    }
}
