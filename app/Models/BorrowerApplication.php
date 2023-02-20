<?php

namespace App\Models;

use App\Models\Presenters\BorrowerApplicationPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BorrowerApplication extends Model
{
    use BorrowerApplicationPresenter;
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'loan_id',
        'requested_amount',
        'is_requirement_submitted',
        'is_requirement_reviewed',
        'is_recommended',
        'recommended_amount',
        'recommendation_message',
        'state',
        'approved_amount',
        'released_date',
        'received_date',
    ];

    /**
     * Local scope for searching customers.
     *
     * @param $query
     * @param string $searchQuery
     * @return void
     */
    public function scopeSearchBorrowerApplications($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->whereHas('loan', function ($query) use ($searchQuery) {
                $query->whereHas('borrower', function ($query) use ($searchQuery) {
                    $query->whereHas('customer', function ($query) use ($searchQuery) {
                        if (!$searchQuery) {
                            $query->whereNull('company')->orWhere('personnel_name', '=', null);
                        } else {
                            $query->where('company', 'LIKE', '%' . $searchQuery . '%')
                                ->orWhere('personnel_name', 'LIKE', '%' . $searchQuery . '%')
                                ->orWhere('name', 'LIKE', '%' . $searchQuery . '%');
                        }
                    });
                });
            });
        });
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
