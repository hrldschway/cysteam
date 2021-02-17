<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    use HasFactory;

    /**
     * Attributes to be set by default when creating an instance of the model.
     *
     * @var array $attributes
     */
    protected $fillable = [
        'customer_id',
        'collect_id',
        'collect_type',
        'is_paid'
    ];

    protected $dates = [
        'due_date_at',
    ];

    /**
     * Get the customer that owns the collection.
     *
     * @return void
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function collect()
    {
        return $this->morphTo('collect');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}