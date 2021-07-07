<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payable extends Model
{
    use HasFactory;

    protected $fillable = [
        'partner_type',
        'partner_id',
        'balance',
        'last_payment',
        'last_payment_at',
    ];

    public function scopeSearchPayables($query, $search = '')
    {
        return $query->whereHas('partner', function($query) use($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                });
    }

    public function partner()
    {
        return $this->morphTo();
    }

    public function payableTransactions()
    {
        return $this->hasMany(PayableTransaction::class);
    }

    public function disbursements()
    {
        return $this->hasMany(Disbursement::class);
    }
}
