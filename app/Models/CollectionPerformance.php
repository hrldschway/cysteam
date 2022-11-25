<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class CollectionPerformance extends Model
{
    use HasFactory, Loggable;

    /**
     * Attributes to be set by default when creating an instance of the model.
     *
     * @var array $attributes
     */
    protected $fillable = [
		'date',
        'past_due_ids',
		'due_ids',
		'payment_ids',
		'due_in_seven_days_ids',
		'past_due',
        'due',
        'payment',
		'due_in_seven_days'
    ];

    protected $dates = [
        'date',
    ];
}
