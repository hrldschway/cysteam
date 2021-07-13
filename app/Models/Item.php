<?php

namespace App\Models;

use Akaunting\Money\Money;
use App\Enums\CostingMethod;
use App\Enums\UnitOfMeasurement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Optix\Media\HasMedia;

class Item extends Model
{
    use HasFactory, HasMedia;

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
        'duration_before_expiration'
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
        $brand = null;

        $this->brand && $brand = ' (' . $this->brand->name . ')';

        return $this->name . $brand;
    }

    public function getVatablePriceAttribute()
    {
        return round(applyTax($this->price), 2);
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
        return $this->in_stock * ($this->price);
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
        if (((strpos(request()->route()->getName(), 'index') !== false) || (strpos(request()->route()->getName(), 'show') !== false)) && (request()->route()->getName() != 'pos.index')) {
            return Money::PHP($value ?? 0)->format();
        }

        return $value;
    }

    /**
     * Accessor for is prescribed attribute.
     *
     * @return void
     */
    public function getIsPrescribedAttribute($value)
    {
        if(!strpos(request()->route()->getName(), 'edit') !== false) {
            return $value === 1 ? true : false;
        }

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

        switch(request()->filter) {
            case "yesterday":
                    $total = $this->cartItems()->whereDate('created_at', Carbon::yesterday())->sum('quantity');
                break;
            case "last7days":
                    $total = $this->cartItems()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('quantity');
                break;
            case "thismonth":
                    $total = $this->cartItems()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('quantity');
                break;
            case "lastmonth":
                    $total = $this->cartItems()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('quantity');
                break;
            case "range":
                    $total = $this->cartItems()->whereDate('created_at', '>=' , request()->start)
                    ->whereDate('created_at', '<=' , request()->end)->sum('quantity');
                break;
            default:
                    $total = $this->cartItems->sum('quantity');
                break;
        }
        
        $whole = (int) $total;
        $fraction = $total - $whole;
        if($fraction == '.0') {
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

        switch(request()->filter) {
            case "yesterday":
                    $total = $this->cartItems()->whereDate('created_at', Carbon::yesterday())->sum('cost_of_sales');
                break;
            case "last7days":
                    $total = $this->cartItems()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('cost_of_sales');
                break;
            case "thismonth":
                    $total = $this->cartItems()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('cost_of_sales');
                break;
            case "lastmonth":
                    $total = $this->cartItems()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('cost_of_sales');
                break;
            case "range":
                    $total = $this->cartItems()->whereDate('created_at', '>=' , request()->start)
                    ->whereDate('created_at', '<=' , request()->end)->sum('cost_of_sales');
                break;
            default:
                    $total = $this->cartItems->sum('cost_of_sales');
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

        switch(request()->filter) {
            case "yesterday":
                    $total = $this->cartItems()->whereDate('created_at', Carbon::yesterday())->sum('gross_profit');
                break;
            case "last7days":
                    $total = $this->cartItems()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('gross_profit');
                break;
            case "thismonth":
                    $total = $this->cartItems()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('gross_profit');
                break;
            case "lastmonth":
                    $total = $this->cartItems()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('gross_profit');
                break;
            case "range":
                    $total = $this->cartItems()->whereDate('created_at', '>=' , request()->start)
                    ->whereDate('created_at', '<=' , request()->end)->sum('gross_profit');
                break;
            default:
                    $total = $this->cartItems->sum('gross_profit');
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
        switch($filter) {
            case "today":
                $query->whereDate('created_at', Carbon::now());
                break;
            case "yesterday":
                $query->whereDate('created_at', Carbon::yesterday());
                break;
            case "last7days":
                $query->whereDate('created_at', '>=', Carbon::now()->subDays(7));
                break;
            case "thismonth":
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                break;
            case "lastmonth":
                $query->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                      ->whereYear('created_at', Carbon::now()->subMonth(1)->year);
                break;
            case "range":
                $query->whereDate('created_at', '>=' , request()->start)
                      ->whereDate('created_at', '<=' , request()->end);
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
        if(!empty($searchQuery)) {
            return $this->hasMany(Inventory::class)
                        ->where('quantity', '>', 0)
                        ->where(function ($query) use ($searchQuery) {
                            $query->wherePurchasePrice($searchQuery)
                                ->orWhere('quantity', $searchQuery)
                                // ->orWhere('trade_type', $searchQuery)
                                ->orWhere('warehouse', $searchQuery);
                                // ->orWhere('state', $searchQuery);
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
    public function supplierItems($searchQuery = '')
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
        return $query->where(function($query) use($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%')
                        ->orWhere('generic_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('item_code', 'LIKE', '%' . $search . '%');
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
    public function scopeHasInventoryQuantity($query) {
        return $query->whereHas('inventories', function($query) {
            $query->where('quantity', '>', 0);
        });
    }

    public function expiredInventories($searchQuery = '')
    {
        if(!empty($searchQuery)) {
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
}
