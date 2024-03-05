<?php

namespace App\Models;

use App\Enums\CostingMethod;
use App\Enums\UnitOfMeasurement;
use Alexmg86\LaravelSubQuery\Traits\LaravelSubQueryTrait;
use App\Models\Presenters\ItemPresenter;
use App\Models\Scopes\Item\ItemLocalScope;
use Chelout\RelationshipEvents\Concerns\HasBelongsToManyEvents;
use Chelout\RelationshipEvents\Traits\HasRelationshipObservables;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Optix\Media\HasMedia;

class Item extends Model
{
    use ItemLocalScope;
    use ItemPresenter;
    use HasFactory;
    use HasMedia;
    use LaravelSubQueryTrait;
    use SoftDeletes;
    use HasBelongsToManyEvents;
    use HasRelationshipObservables;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'income_coa_id',
        'inventory_coa_id',
        'expense_coa_id',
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
        'uom_quantity',
        'brand_id',
        'category_id',
        'section_id',
        'duration_before_expiration',
        'description',
        'is_available',
        'is_active',
        'item_type',
        'width',
        'height',
        'length',
        'weight',
        'is_rewardable',
        'reward_points'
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

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function inventories()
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

    public function inventoryHistories()
    {
        return $this->hasMany(Inventory::class);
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

    public function debtItems()
    {
        return $this->hasMany(DebtItem::class);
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

    public function salespersonItems()
    {
        return $this->hasMany(SalespersonItem::class);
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
            $query->where('id', 'LIKE', '%' . $search . '%')
                ->orWhere('name', 'LIKE', '%' . $search . '%')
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

    public function items()
    {
        return $this->belongsToMany(Item::class, 'item_id')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    public function getTotalInventoryAttribute()
    {
        $totalInventory = $this->inventories()->sum('quantity');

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

    public function itemMedias()
    {
        return $this->hasMany(ItemMedia::class);
    }

    public function itemCounterparts()
    {
        return $this->hasMany(ItemCounterpart::class);
    }

    public function itemHistories()
    {
        return $this->hasMany(ItemHistory::class);
    }

    public function notServedItems()
    {
        return $this->hasMany(NotServedItem::class);
    }

    public function itemInventoryMovements()
    {
        return $this->hasMany(ItemInventoryMovement::class);
    }

    public function merchandiserCustomerItem()
    {
        return $this->hasOne(MerchandiserCustomerItem::class);
    }
}
