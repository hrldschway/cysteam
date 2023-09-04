<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectedInventoryWithdrawal extends Model
{
    use HasFactory, SoftDeletes;

	protected $fillable = [
        'description',
        'value',
        'date',
		'claimed_date',
        'is_confirmed',
		'is_claimed',
    ];

    public function scopeSearchProjectedInventoryWithdrawals($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->where('description', 'LIKE', '%' . $search . '%');
        });
    }
}
