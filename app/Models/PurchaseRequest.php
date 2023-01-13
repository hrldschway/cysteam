<?php

namespace App\Models;

use App\Enums\PurchaseRequestState;
use App\Models\Comment;
use App\Models\PurchaseRequestItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class PurchaseRequest extends Model
{
    use HasFactory, SoftDeletes, Loggable;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'state',
        'supplier_id',
        'volume',
        'weight'
    ];

    protected $appends = [
        'total_amount',
    ];

    public function getTotalAmountAttribute()
    {
        $totalAmount = 0;

        foreach($this->purchaseRequestItems as $purchaseRequestItem) {
            foreach($purchaseRequestItem->sizes as $size) {
                $totalAmount += ($purchaseRequestItem->discounted_unit_price * $size->total_quantity);
            }

            if($purchaseRequestItem->piece_quantity) {
                $totalAmount += $purchaseRequestItem->discounted_unit_price * $purchaseRequestItem->piece_quantity;
            }
        }

        return $totalAmount;
    }

    /**
     * Get all purchase requests.
     *
     * @return void
     */
    public function scopePurchaseRequests($query, $state = 'All', $searchQuery = '')
    {
        return $query->when(in_array($state, PurchaseRequestState::getValues()), function($query) use($state) {
                    $query->whereState($state);
                })->where(function ($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('description', 'LIKE', '%' . $searchQuery . '%');
                });
    }

    /**
     * Get the purchase request items for the purchase request.
     *
     * @param  string $searchQuery
     * @return void
     */
    public function purchaseRequestItems($searchQuery = '')
    {
        return $this->hasMany(PurchaseRequestItem::class)
            ->where(function ($query) use ($searchQuery) {
                $query->where('quantity', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('price', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhereHas('item', function ($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                    });
            });
    }

    /**
     * Get all of the purchase request's comments.
     *
     * @return void
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /**
     * Get the purchase orders for the purchase request.
     *
     * @return void
     */
    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    /**
     * Get the user that owns the purchase request.
     *
     * @return void
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function purchasePlannings()
    {
        return $this->belongsToMany(PurchasePlanning::class)->withTimestamps();
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
