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

    protected $casts = [
        'date' => 'date',
		'claimed_date' => 'date',
        'is_confirmed' => 'boolean',
		'is_claimed' => 'boolean',
    ];

	protected $dates = ['deleted_at'];
}
