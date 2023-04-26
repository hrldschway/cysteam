<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasFactory;

	protected $fillable = [
        'start_date',
        'end_date',
        'metric',
        'target_amount',
    ];

	protected $casts = [
		'start_date' => 'date',
		'end_date' => 'date',
	];
	
}
