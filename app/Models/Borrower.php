<?php

namespace App\Models;

use App\Models\Presenters\BorrowerPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Borrower extends Model
{
    use BorrowerPresenter;
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'borrower_prefix',
        'borrower_no',
        'working_status',
        'description',
    ];

    public function scopeSearchBorrowers($query, $search = '')
    {
        return $query->where(function($query) use($search) {
            $query->whereHas('customer', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%')
                        ->orWhere('company', 'LIKE', '%' . $search . '%');
                });
            })->orWhere(function ($query) use ($search) {
                $query->whereNotNull('borrower_no')
                    ->where('borrower_no', 'LIKE', '%' . $search . '%');
            });
        });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function borrowerGroups()
    {
        return $this->belongsToMany(BorrowerGroup::class)->withTimestamps();
    }

    public function collaterals()
    {
        return $this->hasMany(Collateral::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function collectionTransactions()
    {
        return $this->hasMany(CollectionTransaction::class);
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

    public function banks()
    {
        return $this->hasMany(Bank::class);
    }
}
