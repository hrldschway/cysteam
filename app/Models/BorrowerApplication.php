<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowerApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrower_id',
        'requested_amount',
        'is_requirement_submitted',
        'is_requirement_reviewed',
        'is_recommended',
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
            $query->whereHas('borrower', function ($query) use ($searchQuery) {
				$query->whereHas('customer', function ($query) use ($searchQuery) {
					$query->where('company', 'LIKE','%' . $searchQuery . '%');
				});
			});
        });
    }

    public function borrower()
    {
        return $this->belongsTo(Borrower::class);
    }

}
