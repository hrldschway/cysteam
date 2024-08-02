<?php

namespace App\Models;

use App\Enums\PurchaseOrderState;
use App\Models\Presenters\PurchaseOrderPresenter;
use App\QueryBuilders\PurchaseOrderQueryBuilder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Optix\Media\HasMedia;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseOrder extends Model
{
    use PurchaseOrderPresenter;
    use HasFactory, HasMedia, SoftDeletes, Loggable;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'purchase_order_no',
        'description',
        'state',
        'terms',
        'mode_of_payment',
        'bank',
        'check_number',
        'supplier_receipt_type',
        'supplier_receipt_number',
        'due_date_at',
        'is_paid',
        'expected_delivery_at',
        'purchase_request_id',
        'supplier_id',
        'payable_amount',
        'terms',
        'transaction_number_type',
        'transaction_number',
        'transaction_number_date',
        'volume',
        'weight',
        'notes_and_instruction'
    ];

    protected $dates = [
        'due_date_at',
        'expected_delivery_at',
        'transaction_number_date'
    ];

    protected $appends = [
        'total_ordered_amount',
        'total_gross_sales',
        'updated_total_gross_sales'
    ];

    public function newEloquentBuilder($query): PurchaseOrderQueryBuilder
    {
        return new PurchaseOrderQueryBuilder($query);
    }

    /**
     * Get all purchase orders.
     *
     * @return void
     */
    public function scopePurchaseOrders($query, $state = 'All', $searchQuery = '')
    {
        return $query->when(in_array($state, PurchaseOrderState::getValues()), function ($query) use ($state) {
            $query->whereState($state);
        })->where(function ($query) use ($searchQuery) {
            $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('purchase_order_no', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('description', 'LIKE', '%' . $searchQuery . '%');
        });
    }

    public function scopeSearchPurchaseOrders($query, $search = '')
    {
        return  $query->where(function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%')
                ->orWhere('purchase_order_no', 'LIKE', '%' . $search . '%');
        });
    }

    /**
     * Get the purchase order items for the purchase order.
     *
     * @param  string $searchQuery
     * @return void
     */
    public function purchaseOrderItems($searchQuery = ''): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class)
            ->where(function ($query) use ($searchQuery) {
                $query->where('quantity', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('price', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhereHas('item', function ($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                    });
            });
    }

    /**
     * Get the purchase request that owns the purchase order.
     *
     * @return void
     */
    public function purchaseRequest()
    {
        return $this->belongsTo(PurchaseRequest::class);
    }

    public function receiptEntryInventories()
    {
        return $this->hasManyThrough(ReceiptEntryInventory::class, PurchaseOrderItem::class);
    }

    /**
     * Get the supplier that owns the purchase order.
     *
     * @return void
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function payable()
    {
        return $this->morphOne(Payable::class, 'payable');
    }

    /**
     * Register thumbnails media group.
     *
     * @return void
     */
    public function registerMediaGroups()
    {
        $this->addMediaGroup('thumbnails')->performConversions('thumbnail');
    }
    /**
     * Get the images of item.
     *
     * @return void
     */
    public function images()
    {
        return $this->getMedia('images');
    }

    /**
     * Get the thumbnails of item.
     *
     * @return void
     */
    public function thumbnails()
    {
        return $this->getMedia('thumbnails');
    }

    public function purchaseDiscountSummaries()
    {
        return $this->hasMany(PurchaseDiscountSummary::class);
    }

    public function adjustment()
    {
        return $this->morphOne(Adjustment::class, 'transaction');
    }

    public function payableTransaction()
    {
        return $this->morphOne(PayableTransaction::class, 'source');
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

    public function receiptEntries()
    {
        return $this->hasManyThrough(ReceiptEntry::class, PurchaseOrderItem::class);
    }
}
