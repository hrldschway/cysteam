<?php

namespace App\Models;

use App\Enums\PurchaseOrderState;
use App\Models\Presenters\PurchaseOrderPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Optix\Media\HasMedia;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class PurchaseOrder extends Model
{
    use PurchaseOrderPresenter;
    use HasFactory,HasMedia, SoftDeletes, Loggable;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'state',
        'terms',
        'mode_of_payment',
        'bank',
        'check_number',
        'due_date_at',
        'is_paid',
        'expected_delivery_at',
        'purchase_request_id',
        'supplier_id',
        'payable_amount',
    ];

    protected $dates = [
        'due_date_at',
        'expected_delivery_at',
    ];

    protected $appends = [
        'total_ordered_amount',
    ];

    public function getTotalOrderedAmountAttribute()
    {
        $totalOrderedAmount = 0;

        foreach($this->purchaseOrderItems as $purchaseOrderItem) {
            foreach($purchaseOrderItem->sizes as $size) {
                $totalOrderedAmount += ($purchaseOrderItem->discounted_unit_price * $size->total_quantity);
            }

            if($purchaseOrderItem->piece_quantity) {
                $totalOrderedAmount += $purchaseOrderItem->discounted_unit_price * $purchaseOrderItem->piece_quantity;
            }
        }
        
        return $totalOrderedAmount;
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

    public function scopeSearchPurchaseOrders($query, $searchQuery = '')
    {
        return  $query->where(function ($query) use ($searchQuery) {
            $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('purchase_order_no', 'LIKE', '%' . $searchQuery . '%');
        });
    }

    /**
     * Get the purchase order items for the purchase order.
     *
     * @param  string $searchQuery
     * @return void
     */
    public function purchaseOrderItems($searchQuery = '')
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
