<?php

namespace App\Models;

use App\Models\Presenters\PayableTransactionPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class PayableTransaction extends Model
{
    use PayableTransactionPresenter;
    use HasFactory, SoftDeletes, Loggable;

    protected $fillable = [
        'payable_id',
        'source_type',
        'source_id',
        'due_date_at',
        'invoice_at',
        'invoice_number',
        'amount',
        'balance',
        'remarks',
    ];

    protected $appends = [
        'transaction_type',
    ];

    public function getTransactionTypeAttribute()
    {
        return preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($this->source_type));
    }

    public function payable()
    {
        return $this->belongsTo(Payable::class);
    }

    public function source()
    {
        return $this->morphTo();
    }

    public function disbursements()
    {
        return $this->hasMany(Disbursement::class);
    }

    public function cancelTransaction()
    {
        return $this->morphOne(CancelTransaction::class, 'source');
    }

    public function reference()
    {
        return $this->belongsTo(PayableTransaction::class, 'reference_id');
    }
}
