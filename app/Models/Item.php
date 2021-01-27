<?php

namespace App\Models;

use Akaunting\Money\Money;
use App\Enums\CostingMethod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Optix\Media\HasMedia;

class Item extends Model
{
    use HasFactory, HasMedia;

    protected $fillable = [
        'brand_id',
        'category_id',
        'section_id',
        'name',
        'price',
        'costing_method',
        'reorder_point'
    ];

    protected $attributes = [
        'costing_method' => CostingMethod::FIFO,
        'reorder_point' => 0,
    ];

    protected $enumCasts = [
        'costing_method' => CostingMethod::class,
    ];

    protected $appends = [
        'purchase_price',
        'quantity',
        'cost_of_sales',
        'gross_profit'
    ];

    public function getPurchasePriceAttribute()
    {
        return $this->inventories->avg('purchase_price');
    }

    public function getPriceAttribute($value)
    {
        if (((strpos(request()->route()->getName(), 'index') !== false) || (strpos(request()->route()->getName(), 'show') !== false)) && (request()->route()->getName() != 'pos.index')) {
            return Money::PHP($value ?? 0)->format();
        }

        return $value;
    }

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


        return $total;
    }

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

    public function scopeSearchMedicines($query, $search = '')
    {
        return $query->where(function($query) use($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%')
                        ->orWhere('generic_name', 'LIKE', '%' . $search . '%');
                });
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
                                ->orWhere('trade_type', $searchQuery)
                                ->orWhere('warehouse', $searchQuery)
                                ->orWhere('state', $searchQuery);
                        })->orderBy('purchase_date');
        }

        return $this->hasMany(Inventory::class)
            ->where('quantity', '>', 0)
            ->orderBy('purchase_date');
    }

    public function manufacturers($searchQuery = '')
    {
        return $this->belongsToMany(Manufacturer::class)
                    ->withTimestamps()
                    ->select('id', 'name')
                    ->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    public function supplierItems($searchQuery = '')
    {
        return $this->hasMany(SupplierItem::class)
                    ->select('id', 'name')
                    ->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class)->withTimestamps();
    }

    public function purchaseOrderItem()
    {
        return $this->hasOne(PurchaseOrderItem::class);
    }

    public function stockAdjustments()
    {
        return $this->hasMany(StockAdjustment::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function scopeHasInventoryQuantity($query) {
        return $query->whereHas('inventories', function($query) {
            $query->where('quantity', '>', 0);
        });
    }

    public function registerMediaGroups()
    {
        $this->addMediaGroup('thumbnails')->performConversions('thumbnail');
    }

    public function images()
    {
        return $this->getMedia('images');
    }

    public function thumbnails()
    {
        return $this->getMedia('thumbnails');
    }
}
