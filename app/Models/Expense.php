<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;
use Akaunting\Money\Money;
use Illuminate\Support\Carbon;

class Expense extends Model
{
    use HasFactory, HasMedia;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'expense_category',
        'particulars',
        'reference',
        'payee',
        'amount',
        'date_expense',
        'trucking_id',
        'type_of_expense',
        'withholding_tax',
        'tax_amount',
        'tin_number',
        'is_recurring',
        'recurring_date',
        'recurring_end_at',
        'expense_id',
        'vendor_id',
        'chart_of_account_id'
    ];

    /**
     * Get the user that owns the expense.
     *
     * @return void
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Local scope for filtering expense.
     *
     * @param  object $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchExpenses($query, $searchQuery)
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('particulars', 'LIKE' , '%' . $searchQuery . '%')
                ->orWhere('reference', 'LIKE' , '%' . $searchQuery . '%')
                ->orWhere('payee', 'LIKE' , '%' . $searchQuery . '%')
                ->orWhereHas('user', function ($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                })->orWhereHas('chartOfAccount', function ($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                })->orWhere('expense_category', 'LIKE' , '%' . $searchQuery . '%');
        });
    }

    /**
     * Accessor for amount attribute.
     *
     * @return void
     */
    // public function getAmountAttribute($value)
    // {
    //     if((strpos(request()->route()->getName(), 'index') !== false) || (strpos(request()->route()->getName(), 'show') !== false) || (strpos(request()->route()->getName(), 'details') !== false)) {
    //         return Money::PHP($value ?? 0)->format();
    //     }

    //     return $value;
    // }

    /**
     * Local scope for filtering expense by date.
     *
     * @param object $query
     * @param string $filter
     * @return void
     */
    public function scopeFilterByDate($query, $filter = null)
    {
        switch($filter) {
            case "today":
                $query->whereDate('date_expense', Carbon::now());
                break;
            case "yesterday":
                $query->whereDate('date_expense', Carbon::yesterday());
                break;
            case "last7days":
                $query->whereDate('date_expense', '>=', Carbon::now()->subDays(7));
                break;
            case "thismonth":
                $query->whereMonth('date_expense', Carbon::now()->month)
                      ->whereYear('date_expense', Carbon::now()->year);
                break;
            case "lastmonth":
                $query->whereMonth('date_expense', Carbon::now()->subMonth(1)->month)
                      ->whereYear('date_expense', Carbon::now()->subMonth(1)->year);
                break;
            case "range":
                $query->whereDate('date_expense', '>=' , request()->start)
                      ->whereDate('date_expense', '<=' , request()->end);
                break;
            default:
                $query->whereDate('date_expense', Carbon::now());
                break;
        }
    }

    /**
     * Register thumbnails media group.
     *
     * @return void
     */
    public function registerMediaGroups()
    {
        $this->addMediaGroup('thumbnails')->performConversions('thumbnail');
    }

    /**
     * Get the images of item.
     *
     * @return void
     */
    public function images()
    {
        return $this->getMedia('images');
    }

    /**
     * Get the thumbnails of item.
     *
     * @return void
     */
    public function thumbnails()
    {
        return $this->getMedia('thumbnails');
    }

    public function trucking()
    {
        return $this->belongsTo(Trucking::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

    public function expenseDistributions()
    {
        return $this->hasMany(ExpenseDistribution::class);
    }
}
