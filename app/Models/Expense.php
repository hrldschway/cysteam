<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;
use Akaunting\Money\Money;
use Illuminate\Support\Carbon;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Expense extends Model
{
    use HasFactory, HasMedia, Loggable;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'document_id',
        'employee_id',
        'supplier_id',
        'asset_id',
        'reference',
        'particulars',
        'trucking_id',
        'expense_at',
        'is_paid',
        'user_id'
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
            $query->where('particulars', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('reference', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('payee', 'LIKE', '%' . $searchQuery . '%')
                ->orWhereHas('user', function ($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                })->orWhereHas('employee', function ($query) use ($searchQuery) {
                    $query->where('first_name', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $searchQuery . '%');
                })->orWhere('expense_category', 'LIKE', '%' . $searchQuery . '%');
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
        switch ($filter) {
            case "today":
                $query->whereDate('expense_at', Carbon::now());
                break;
            case "range":
                $query->whereDate('expense_at', '>=', request()->start)
                    ->whereDate('expense_at', '<=', request()->end);
                break;
            case "currentMonth":
                $query->whereMonth('expense_at', Carbon::now()->month);
                break;
            case "thisYear":
                $query->whereYear('expense_at', Carbon::now()->year);
                break;
            default:
                $query->whereMonth('expense_at', Carbon::now()->month);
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

    public function expenseDistributions()
    {
        return $this->hasMany(ExpenseDistribution::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
