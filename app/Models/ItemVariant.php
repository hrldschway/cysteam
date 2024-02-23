<?php

namespace App\Models;

use App\Traits\CartItemInventorable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class ItemVariant extends Model
{
    use HasFactory, CartItemInventorable, Loggable;

    protected $fillable = [
        'variant_id',
        'item_id',
        'price',
        'cost'
    ];

    protected $appends = [
        'estimated_cost'
    ];

    public function scopeSearchItemVariants($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->whereHas('variant', function ($query) use ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            });
        });
    }

    public function getEstimatedCostAttribute()
    {
        $itemIngredientCost = 0;

        if ($this->itemIngredients->isNotEmpty()) {
            $itemIngredientsWithCost = $this->itemIngredients()
                    ->where(function ($query) {
                        $query->where('cost', '!=' , null)
                            ->orWhere('cost', '!=' , 0);
                    })->get();

            foreach ($itemIngredientsWithCost as $itemIngredient) {
                $itemIngredientCost += $itemIngredient->cost;
            }

            $itemIngredients = $this->itemIngredients()
                    ->where(function ($query) {
                        $query->where('cost', null)
                            ->orWhere('cost', 0);
                    })->get();

            foreach ($itemIngredients as $itemIngredient) {
                $ingredient = $itemIngredient->ingredient;
                
                if ($ingredient && $ingredient->inventories->isNotEmpty()) {
                    $inventories = $this->getItemInventories($ingredient);
                    $inventory = collect($inventories)->first();

                    $itemIngredientCost += ($itemIngredient->quantity * object_get($inventory, 'purchase_price', 0));
                }
            }
        }

        return $itemIngredientCost;
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function variant()
    {
        return $this->belongsTo(Variant::class);
    }

    public function itemIngredients()
    {
        return $this->hasMany(ItemIngredient::class);
    }
}
