<?php

namespace App\Models;

use App\Models\Presenters\PayablePresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Payable extends Model
{
    use PayablePresenter;
    use HasFactory, Loggable;

    protected $fillable = [
        'partner_type',
        'partner_id',
        'balance',
        'last_payment',
        'last_payment_at',
    ];

    public function scopeSearchPayables($query, $search = '')
    {
        return $query->whereHas('partner', function ($query) use ($search) {
            $query->when(in_array('name', $query->getModel()->getFillable()), function ($query) use ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            })->when(in_array('company', $query->getModel()->getFillable()), function ($query) use ($search) {
                $query->where('personnel_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('extension_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('company', 'LIKE', '%' . $search . '%');
            })->when(in_array('first_name', $query->getModel()->getFillable()), function ($query) use ($search) {
                $query->where('first_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('middle_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('last_name', 'LIKE', '%' . $search . '%');
            });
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
