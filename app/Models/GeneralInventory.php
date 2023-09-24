<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class GeneralInventory extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'user_id',
        'item_id',
        'source_type',
        'source_id',
        'date',
        'reference_number',
        'remarks',
        'stock_on_hand',
        'debit',
        'credit'
    ];

    protected $casts = [
        'date' => 'datetime:Y-m-d'
    ];

    public function getDebitAttribute($value)
    {
        if (preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $value)) {
            $whole = (int) $value;
            $fraction = $value - $whole;
            if ($fraction == '.0') {
                return round($whole, 3);
            }
        }

        if ($value) {
            return round($value, 3);
        }
    }

    public function getCreditAttribute($value)
    {
        if (preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $value)) {
            $whole = (int) $value;
            $fraction = $value - $whole;
            if ($fraction == '.0') {
                return round($whole, 3);
            }
        }

        if ($value) {
            return round($value, 3);
        }
    }

    public function source()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
