<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class PurchasePlanning extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'from_at',
        'to_at',
        'description',
    ];

    public function scopeSearchPurchasePlannings($query, $search = '')
    {
        $query->where(function ($query) use ($search) {
            $query->where('from_at', 'LIKE', '%' . $search . '%')
                    ->orWhere('to_at', 'LIKE', '%' . $search . '%')
                    ->orWhere('description', 'LIKE', '%' . $search . '%');
        });
    }

    public function purchaseRequests()
    {
        return $this->belongsToMany(PurchaseRequest::class)->withTimestamps();
    }
}
