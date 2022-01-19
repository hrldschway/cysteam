<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class AccountTitle extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'name',
    ];

    public function scopeSearchAccountTitles($query, $search = '')
    {
        return $query->where(function($query) use($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                });
    }

    public function expenseDistribution()
    {
        return $this->hasMany(ExpenseDistribution::class);
    }

    public function pettyCashDisbursements()
    {
        return $this->hasMany(PettyCashDisbursement::class);
    }
}
