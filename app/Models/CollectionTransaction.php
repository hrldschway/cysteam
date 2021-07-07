<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class CollectionTransaction extends Model
{
    use HasFactory;

    /**
     * Attributes to be set by default when creating an instance of the model.
     *
     * @var array $attributes
     */
    protected $fillable = [
        'collection_id',
        'source_id',
        'source_type',
        'amount',
        'due_date_at',
        'type',
        'reference_id',
        'balance'
    ];

    protected $dates = [
        'due_date_at',
    ];

    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }

    public function source()
    {
        return $this->morphTo('source');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function reference()
    {
        return $this->belongsTo(CollectionTransaction::class, 'reference_id');
    }
}
