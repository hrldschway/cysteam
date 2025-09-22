<?php

namespace App\Models;

use App\Models\Presenters\CollectionTransactionPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class CollectionTransaction extends Model
{
    use CollectionTransactionPresenter;
    use HasFactory, SoftDeletes, Loggable;

    /**
     * Attributes to be set by default when creating an instance of the model.
     *
     * @var array $attributes
     */
    protected $fillable = [
        'collection_id',
        'collection_group_id',
        'borrower_id',
        'loan_id',
        'source_id',
        'source_type',
        'amount',
        'remarks',
        'due_date_at',
        'type',
        'reference_id',
        'cancelled_cart_id',
        'balance',
        'loan_balance',
        'extra_parameter',
        'transaction_code',
        'payment_type',
        'amortization_schedule_id',
		'principal_balance',
		'interest_balance',
		'vat_balance',
		'original_due_date_at',
        'cancelled_at'
    ];

    protected $dates = [
        'due_date_at',
		'original_due_date_at',
        'cancelled_at'
    ];

    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }

	// Define the relationship for the reference_id foreign key
    public function referenceParent()
    {
        return $this->belongsTo(CollectionTransaction::class, 'reference_id');
    }

    // Define the inverse relationship for the reference_id foreign key
    public function referenceParentBy()
    {
        return $this->hasMany(CollectionTransaction::class, 'reference_id');
    }

    public function collectionGroup()
    {
        return $this->belongsTo(CollectionGroup::class);
    }

    public function borrower()
    {
        return $this->belongsTo(Borrower::class);
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function source()
    {
        return $this->morphTo('source');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function reference()
    {
        return $this->belongsTo(CollectionTransaction::class, 'reference_id');
    }

    public function scopeSearchCollectionTransactions($query, $search = '')
    {
        return $query->whereHas('collection', function ($query) use ($search) {
            $query->whereHas('customer', function ($query) use ($search) {
                $query->where('personnel_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('company', 'LIKE', '%' . $search . '%')
                    ->orWhere('extension_name', 'LIKE', '%' . $search . '%')
                    ->orWhereHas('customerCarts', function ($query) use ($search) {
                        $query->where('reference_number', 'LIKE', '%' . $search . '%')
                            ->orWhere('si_number', 'LIKE', '%' . $search . '%')
                            ->orWhere('dr_number', 'LIKE', '%' . $search . '%');
                    });
            });
        });
    }

    public function cancelTransaction()
    {
        return $this->morphOne(CancelTransaction::class, 'source');
    }

    public function scopeFilterByDate($query, $filter = null)
    {
        switch ($filter) {
            case "today":
                $query->whereDate('due_date_at', Carbon::now());
                break;
            case "range":
                $query->whereDate('due_date_at', '>=', request()->start)
                    ->whereDate('due_date_at', '<=', request()->end);
                break;
            case "currentMonth":
                $query->whereMonth('due_date_at', Carbon::now()->month);
                break;
            case "thisYear":
                $query->whereYear('due_date_at', Carbon::now()->year);
                break;
            default:
                $query->whereMonth('due_date_at', Carbon::now()->month);
                break;
        }
    }

    public function amortizationSchedule()
    {
        return $this->belongsTo(AmortizationSchedule::class, 'amortization_schedule_id');
    }

	public function receiptLoanBalance() {
		return $this->hasOne(ReceiptLoanBalance::class);
	}	

    public function deductions()
    {
        return $this->hasMany(Deduction::class);
    }

    public function cancelledCart()
    {
        return $this->belongsTo(Cart::class, 'cancelled_cart_id');
    }

    public function loanFundTransaction()
    {
        return $this->belongsTo(LoanFundTransaction::class);
    }
}
