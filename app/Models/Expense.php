<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;

class Expense extends Model
{
    use HasFactory,HasMedia;

    protected $fillable = [
        'user_id',
        'operating_expense',
        'payee',
        'amount',
        'date_expense'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeSearchExpenses($query, $searchQuery)
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('operating_expense', $searchQuery)
                ->orWhere('payee', $searchQuery)
                ->orWhere('amount', $searchQuery)
                ->orWhereHas('user', function ($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                });
        });
    }

    /**
     * Accessor for amount attribute.
     * 
     * @return void
     */
    public function getAmountAttribute($value)
    {
        if (!strpos(request()->route()->getName(), 'edit') !== false) {
            return 'PHP ' . number_format($value, 2);
        }

        return $value;
    }

    /**
     * Accessor for date expense attribute.
     * 
     * @return void
     */
    public function getDateExpenseAttribute($value)
    {
        if (!strpos(request()->route()->getName(), 'edit') !== false) {
            return date('F j, Y', strtotime($value));
        }

        return $value;
    }

    public function medias()
    {
        return $this->morphToMany(Media::class, 'mediable');
    }
}
