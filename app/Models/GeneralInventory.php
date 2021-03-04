<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralInventory extends Model
{
    use HasFactory;

    public function getDebitAttribute($value)
    {
        if(preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $value)) {
            $whole = (int) $value;
            $fraction = $value - $whole;
            if($fraction == '.0') {
                return $whole;
            }
        }
        
        return $value;
    }

    public function getCreditAttribute($value)
    {
        if(preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $value)) {
            $whole = (int) $value;
            $fraction = $value - $whole;
            if($fraction == '.0') {
                return $whole;
            }
        }
        
        return $value;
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
