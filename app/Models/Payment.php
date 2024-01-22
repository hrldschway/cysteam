<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Support\Carbon;

use function PHPUnit\Framework\returnSelf;

class Payment extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'customer_id',
        'user_id',
        'collection_transaction_id',
        'amount',
        'amount_to_words',
        'business_style',
        'payment_for',
        'is_full',
        'payment_type',
        'payment_amount_type',
        'receipt_type',
        'receipt_number',
        'bank',
        'check_number',
        'is_bounced_check',
        'date',
        'change',
		'principal_balance',
		'interest_balance',
		'vat_balance',
		'penalty_balance'
    ];

    protected $appends = [
        'transaction',
    ];

    public function getTransactionAttribute()
    {
        if ($this->collectionTransaction) {
            switch ($this->collectionTransaction->source_type) {
                case Cart::class:
                        if ($this->collectionTransaction->source->si_number) {
                            return "Cart (SI No.:" . $this->collectionTransaction->source->si_number . ")";
                        } elseif ($this->collectionTransaction->source->dr_number) {
                            return $this->collectionTransaction->source->dr_number;
                        } else {
                            return "Cart (Reference No.:" . $this->collectionTransaction->source->reference_number . ")";
                        }
                    break;
                case Debt::class:
                        return "Debt";
                    break;
            }
        }
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function collect()
    {
        return $this->morphTo('collect');
    }

    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }

    public function user()
    {
      return $this->belongsTo(User::class);
    }

    public function collectionTransaction()
    {
        return $this->belongsTo(CollectionTransaction::class);
    }

    public function paymentAmountDetails()
    {
        return $this->morphMany(PaymentAmountDetail::class, 'source');
    }

    public function scopeFilterByDate($query, $filter = null)
    {
        switch ($filter) {
            case "today":
                $query->whereDate('created_at', Carbon::now());
                break;
            case "range":
                $query->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end);
                break;
            case "currentMonth":
                $query->whereMonth('created_at', Carbon::now()->month);
                break;
            case "thisYear":
                $query->whereYear('created_at', Carbon::now()->year);
                break;
            default:
                $query->whereMonth('created_at', Carbon::now()->month);
                break;
        }
    }

    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }
}
