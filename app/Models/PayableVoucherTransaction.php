<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayableVoucherTransaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'payable_voucher_id',
        'chart_of_account_id',
        'account_id',
        'account_name',
        'debit',
        'credit',
        'user_id'
    ];

    public function scopeSearchPayableVoucherTransactions($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->orWhereHas('chartOfAccount', function ($query) use ($search) {
                $query->where('code', 'LIKE', '%' . $search . '%')
                    ->orWhere('name', 'LIKE', '%' . $search . '%');
            })->orWhere('account_id', 'LIKE', '%' . $search . '%')
                ->orWhere('account_name', 'LIKE', '%' . $search . '%');
        });
    }

    public function payableVoucher()
    {
        return $this->belongsTo(PayableVoucher::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
