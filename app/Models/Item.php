<?php

namespace App\Models;

use App\Enums\CostingMethod;
use App\Enums\UnitOfMeasurement;
use Alexmg86\LaravelSubQuery\Traits\LaravelSubQueryTrait;
use App\Enums\ItemType;
use App\Helpers\AttributeAccessorHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Optix\Media\HasMedia;

class Item extends Model
{
    use HasFactory, HasMedia, LaravelSubQueryTrait, SoftDeletes;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'item_code',
        'box_code',
        'package_code',
        'generic_name',
        'effects',
        'price',
        'costing_method',
        'is_prescribed',
        'reorder_point',
        'unit_of_measurement',
        'brand_id',
        'category_id',
        'section_id',
        'duration_before_expiration',
        'is_promo',
        'description',
        'is_available',
        'item_type'
    ];

    /**
     * Set the default value of specified attributes.
     *
     * @var array
     */
    protected $attributes = [
        'costing_method' => CostingMethod::FIFO,
        'reorder_point' => 0,
        'unit_of_measurement' => UnitOfMeasurement::PIECE,
        'is_available' => true,
    ];

    /**
     * Cast the attributes in enum.
     *
     * @var array
     */
    protected $enumCasts = [
        'costing_method' => CostingMethod::class,
        'unit_of_measurement' => UnitOfMeasurements::class,
    ];

    /**
     * Append the attributes when retrieving the model.
     *
     * @var array
     */
    protected $appends = [
        'name_with_brand',
        'purchase_price',
        'quantity',
        'cost_of_sales',
        'gross_profit',
        'in_stock',
        'inventory_value',
        'retail_value',
        'potential_profit',
        'margin',
        'vatable_price',
        'price_with_tax',
    ];

    public function getNameWithBrandAttribute()
    {
        // Todo: make this per account setting
        $brand = '';
        if ($this->brand && isset($this->brand) && isset($this->brand->name)) {
            $brand = ' (' . $this->brand->name . ')';
        }

        return $this->name . $brand;
    }

    public function getVatablePriceAttribute()
    {
        $price = round(applyTax($this->price), 2);

        if ($this->item_type == ItemType::SERVICES && $this->itemVariants->isNotEmpty()) {
            $itemVariants = $this->itemVariants;
            $itemVariantPrice = 0;

            foreach ($itemVariants as $itemVariant) {
                $itemVariantPrice += $itemVariant->price;
            }

            $price = AttributeAccessorHelper::divnum($itemVariantPrice, $itemVariants->count());
        }

        return $price;
    }

    public function getPriceWithTaxAttribute()
    {
        return round(applyTax($this->price), 2);
    }

    /**
     * Accessor for purchase price attribute.
     *
     * @return void
     */
    public function getPurchasePriceAttribute()
    {
        return $this->inventories->avg('purchase_price');
    }

    public function getInStockAttribute()
    {
        return $this->inventories->sum('quantity');
    }

    public function getInventoryValueAttribute()
    {
        return $this->in_stock * $this->purchase_price;
    }

    public function getRetailValueAttribute()
    {
        return $this->in_stock * ($this->price_with_tax);
    }

    public function getPotentialProfitAttribute()
    {
        return $this->retail_value - $this->inventory_value;
    }

    public function getMarginAttribute()
    {
        $retailValue = $this->retail_value;
        $itemCost = 0;
        foreach ($this->inventories as $inventory) {
            $itemCost += $inventory->quantity * ($this->purchase_price / getBaseValueWithTax());
        }
        $salesLessCost = $retailValue - $itemCost;

        if ($salesLessCost && $retailValue) {
            return $margin = ($salesLessCost / $retailValue) * 100;
        } else {
            return $margin = 0;
        }
    }

    /**
     * Accessor for item price attribute.
     *
     * @return void
     */
    public function getItemPriceAttribute($value)
    {
        return $value;
    }

    /**
     * Accessor for is prescribed attribute.
     *
     * @return void
     */
    public function getIsPrescribedAttribute($value)
    {
        return $value;
    }

    /**
     * Get the sum of quantity of item that have been sold.
     *
     * @return void
     */
    public function getQuantityAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                    $total = $this->cartItems()->whereDate('created_at', Carbon::now())->sum('quantity');
                 break;
            case "range":
                    $total = $this->cartItems()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('quantity');
                break;
            default:
                    $total = $this->cartItems()->whereDate('created_at', Carbon::now())->sum('quantity');
                break;
        }

        $whole = (int) $total;
        $fraction = $total - $whole;
        if ($fraction == '.0') {
            return $whole;
        }

        return $total;
    }

    /**
     * Get the sum of cost of sales of item that have been sold.
     *
     * @return void
     */
    public function getCostOfSalesAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                    $total = $this->cartItems()->whereDate('created_at', Carbon::now())->sum('cost_of_sales');
                break;
            case "range":
                    $total = $this->cartItems()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('cost_of_sales');
                break;
            default:
                    $total = $this->cartItems()->whereDate('created_at', Carbon::now())->sum('cost_of_sales');
                break;
        }


        return $total;
    }

    /**
     * Get the sum of gross_profit of item that have been sold.
     *
     * @return void
     */
    public function getGrossProfitAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                    $total = $this->cartItems()->whereDate('created_at', Carbon::now())->sum('gross_profit');
                 break;
            case "range":
                    $total = $this->cartItems()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('gross_profit');
                break;
            default:
                    $total = $this->cartItems()->whereDate('created_at', Carbon::now())->sum('gross_profit');
                break;
        }

        return $total;
    }

    /**
     * Local scope for filtering item by date.
     *
     * @param object $query
     * @param string $filter
     * @return void
     */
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
            default:
                $query->whereDate('created_at', Carbon::now());
                break;
        }
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function inventories($searchQuery = '')
    {
        if (!empty($searchQuery)) {
            return $this->hasMany(Inventory::class)
                        ->where('quantity', '>', 0)
                        ->where(function ($query) use ($searchQuery) {
                            $query->wherePurchasePrice($searchQuery)
                                ->orWhere('quantity', $searchQuery)
                                ->orWhere('warehouse', $searchQuery);
                        });
        }

        return $this->hasMany(Inventory::class)
            ->where('quantity', '>', 0);
    }

    /**
     * The labels that belongs to me
     *
     * @return void
     */
    public function labels($searchQuery = '')
    {
        return $this->belongsToMany(Label::class)
                    ->withTimestamps()
                    ->select('id', 'name')
                    ->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    /**
     * The manufacturers that belong to the item.
     *
     * @return void
     */
    public function manufacturers($searchQuery = '')
    {
        return $this->belongsToMany(Manufacturer::class)
                    ->withTimestamps()
                    ->select('id', 'name')
                    ->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    /**
     * Get the supplier items for the item.
     *
     * @return void
     */
    public function supplierItems()
    {
        return $this->hasMany(SupplierItem::class);
    }

    /**
     * The suppliers that belongs to item.
     *
     * @return void
     */
    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class)->withTimestamps();
    }

    /**
     * The purchase order item that belongs to item.
     *
     * @return void
     */
    public function purchaseOrderItem()
    {
        return $this->hasOne(PurchaseOrderItem::class);
    }

    /**
     * Local scope for searching items.
     *
     * @param  $query
     * @param  string $search
     * @return void
     */
    public function scopeSearchItems($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%')
                        ->orWhere('generic_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('item_code', 'LIKE', '%' . $search . '%')
                        ->orWhereHas('brand', function ($query) use ($search) {
                            $query->where('name', 'LIKE', '%' . $search . '%');
                        });
        });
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

    /**
     * Get the stock adjustments of item.
     *
     * @return void
     */
    public function stockAdjustments()
    {
        return $this->hasMany(StockAdjustment::class);
    }

    /**
     * Get the cart items of item.
     *
     * @return void
     */
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Local scope for checking inventory with quantity.
     *
     * @param  string $query
     * @return void
     */
    public function scopeHasInventoryQuantity($query)
    {
        return $query->whereHas('inventories', function ($query) {
            $query->where('quantity', '>', 0);
        });
    }

    public function expiredInventories($searchQuery = '')
    {
        if (!empty($searchQuery)) {
            return $this->hasMany(ExpiredInventory::class)
                        ->where(function ($query) use ($searchQuery) {
                            $query->wherePurchasePrice($searchQuery)
                                ->orWhere('quantity', $searchQuery)
                                ->orWhere('warehouse', $searchQuery);
                        })->orderBy('purchase_date');
        }

        return $this->hasMany(ExpiredInventory::class)
            ->orderBy('purchase_date');
    }

    public function truckingItems()
    {
        return $this->hasMany(TruckingItem::class);
    }

    public function bookingItems()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function inventoryAdjustments()
    {
        return $this->hasMany(InventoryAdjustment::class);
    }

    public function generalInventories()
    {
        return $this->hasMany(GeneralInventory::class);
    }

    public function inventoryCountDiscrepancies()
    {
        return $this->hasMany(InventoryCountDiscrepancy::class);
    }

    public function receiptEntry()
    {
        return $this->hasOne(ReceiptEntry::class);
    }

    public function itemEndingInventories()
    {
        return $this->hasMany(ItemEndingInventory::class);
    }

    public function pricingItems()
    {
        return $this->hasMany(PricingItem::class);
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class)->withTimestamps();
    }

    public function receiptEntryInventories()
    {
        return $this->hasMany(ReceiptEntryInventory::class);
    }

    public function adjustmentRequestItems()
    {
        return $this->hasMany(AdjustmentRequestItem::class);
    }

    public function receiptItems()
    {
        return $this->hasMany(ReceiptItem::class);
    }

    public function inventoryWithdrawalItems()
    {
        return $this->hasMany(InventoryWithdrawalItem::class);
    }

    public function itemIngredients()
    {
        return $this->hasMany(ItemIngredient::class, 'item_id');
    }

    public function ingredients()
    {
        return $this->hasMany(ItemIngredient::class, 'ingredient_id');
    }

    public function promoItems()
    {
        return $this->belongsToMany(Item::class, 'promo_items', 'item_id', 'promo_id')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    public function items()
    {
        return $this->belongsToMany(Item::class, 'promo_items', 'promo_id', 'item_id')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    public function getTotalInventoryAttribute()
    {
        $totalInventory = $this->inventories()->sum('quantity');
        if ($this->is_promo) {
            $promoItemQuantities = [];
            foreach ($this->promoItems as $promoItem) {
                $promoItemQuantities[] = floor($promoItem->inventories()->sum('quantity') / $promoItem->pivot->quantity);
            }
            $totalInventory = min($promoItemQuantities);
        }
        return trimTrailingZeroes($totalInventory);
    }

    public function scopeWithWhereHas($query, $relation, $constraint)
    {
        return $query->whereHas($relation, $constraint)
                    ->with([$relation => $constraint]);
    }

    public function badOrderItems()
    {
        return $this->hasMany(BadOrderItem::class);
    }

    public function itemVariants()
    {
        return $this->hasMany(ItemVariant::class);
    }

    public function modifierItems()
    {
        return $this->hasMany(ModifierItem::class);
    }

    public function modifiers()
    {
        return $this->belongsToMany(Modifier::class)->withTimestamps();
    }

    public function floatingInventories()
    {
        return $this->hasMany(FloatingInventory::class);
    }
    
    public function cartItemInventories()
    {
        return $this->hasMany(CartItemInventory::class);
    }
}
