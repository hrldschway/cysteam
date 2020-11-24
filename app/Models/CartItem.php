<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use BenSampo\Enum\Traits\CastsEnums;
use App\Enums\CartItemState;

class CartItem extends Model
{
    use HasFactory;

    /**
     * Attributes to be set by default when creating an instance of the model.
     *
     * @var array $attributes
     */
    protected $attributes = [
        'state' => CartItemState::COMPLETED
    ];

    /**
     * Cast the specified attributes to their other data types.
     *
     * @var array $enumCasts
     */
    protected $enumCasts = [
        'state' => CartItemState::class
    ];

    /**
     * Get the medicine that owns the cart item.
     *
     * @return void
     */
    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    /**
     * Get the user that owns the cart item.
     *
     * @return void
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the cart that owns the cart item.
     *
     * @return void
     */
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Local scope for searching cart items.
     *
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeCartItems($query, $searchQuery = '')
    {
        return $query->whereHas('medicine', function($query) use($searchQuery) {
                        $query->whereName($searchQuery);
                    })->where(function($query) use($searchQuery) {
                        $query->whereQuantity($searchQuery);
                    });
    }

    public function inventories()
    {
        return $this->belongsToMany(Inventory::class)->withPivot('inventory_id', 'quantity')->withTimestamps();
    }
}
