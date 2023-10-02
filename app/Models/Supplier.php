<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Optix\Media\HasMedia;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Supplier extends Model
{
    use HasFactory, HasMedia, SoftDeletes, Loggable;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'address',
        'contacts',
        'tin',
        'mode_of_payment',
        'terms',
        'is_principal',
        'withholding_tax',
        'vat_type',
        'is_vatable',
        'is_trailing_discount',
    ];

    protected $attributes = [
        'withholding_tax' => 0
    ];

    /**
     * Local scope for searching suppliers.
     *
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchSuppliers($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('email', $searchQuery)
                ->orWhere('address', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('contacts', $searchQuery);
        });
    }

    /**
     * Get the supplier items for the supplier.
     *
     * @return void
     */
    public function supplierItems($searchQuery = '')
    {
        return $this->hasMany(SupplierItem::class)
            ->whereHas('item', function ($query) use ($searchQuery) {
                $query->where('name', 'LIKE', '%' . $searchQuery . '%');;
            });
    }

    /**
     * The items that belongs to supplier.
     *
     * @return void
     */
    public function items()
    {
        return $this->belongsToMany(Item::class)->withTimestamps();
    }

    /**
     * Get the purchase orders for the supplier.
     *
     * @return void
     */
    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function inventoryWithdrawals()
    {
        return $this->hasMany(InventoryWithdrawal::class);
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

    public function purchaseRequestItems()
    {
        return $this->hasMany(PurchaseRequestItem::class);
    }

    public function supplierDiscounts()
    {
        return $this->hasMany(SupplierDiscount::class);
    }

    public function supplierItemDiscounts()
    {
        return $this->hasMany(SupplierItemDiscount::class);
    }

    public function adjustment()
    {
        return $this->morphOne(Adjustment::class, 'partner');
    }

    public function payable()
    {
        return $this->morphOne(Payable::class, 'partner');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function claim()
    {
        return $this->morphOne(Claim::class, 'partner');
    }

    public function wallet()
    {
        return $this->morphOne(Wallet::class, 'partner');
    }

    public function pettyCashDisbursements()
    {
        return $this->hasMany(PettyCashDisbursement::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function purchaseRequests()
    {
        return $this->hasMany(PurchaseRequest::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

    public function file()
    {
        return $this->morphOne(File::class, 'file');
    }
}
