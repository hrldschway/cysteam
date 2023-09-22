<?php

namespace App\Models;

use App\Models\Presenters\ReceiptEntryInventoryPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class ReceiptEntryInventory extends Model
{
    use HasFactory, Loggable;
    use ReceiptEntryInventoryPresenter;

    protected $fillable = [
        'item_id',
        'user_id',
        'receipt_entry_id',
        'warehouse_id',
        'purchase_order_item_id',
        'purchase_price',
        'quantity',
        'batch',
        'mrr_number',
        'bank',
        'check_number',
        'purchase_date',
        'received_at',
        'state',
        'is_free',
        'has_inventory',
        'lot_number',
        'expiration_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'received_at' => 'date:Y-m-d',
    ];

    public function getQuantityAttribute($value)
    {
        $whole = (int) $value;
        if ($whole && $value) {
            $fraction = $value - $whole;
            if ($fraction == '.0') {
                return $whole;
            }

            return $value;
        }
        return 0;
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function purchaseOrderItem()
    {
        return $this->belongsTo(PurchaseOrderItem::class);
    }

    public function receiptEntry()
    {
        return $this->belongsTo(ReceiptEntry::class);
    }

    public function history()
    {
        return $this->morphOne(History::class, 'source');
    }

    public function generalInventory()
    {
        return $this->morphOne(GeneralInventory::class, 'source');
    }
}
