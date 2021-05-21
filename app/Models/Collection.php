<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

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

    protected $appends = [
        'receivable'
    ];

    public function getReceivableAttribute() {

        if ($this->due_date_at == Carbon::today() && $this->is_paid == 0) {

            $receivable = 0;
            switch ($this->collect_type) {
                case "App\Models\Cart":
                    $receivable += $this->collect->total_sales;
                    break;
                case "App\Models\Debt":
                    $receivable += $this->collect->amount_due;
                    break;
            }
            return floatval($receivable);
        }
    }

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