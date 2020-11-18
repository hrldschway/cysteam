<?php

namespace App\Models;

use App\Enums\CartState;
use App\Enums\CartPaymentType;
use App\Enums\TruckingState;
use App\Enums\ModeOfPayment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use BenSampo\Enum\Traits\CastsEnums;

class Cart extends Model
{
    use HasFactory, CastsEnums;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'state',
        'payment_type',
        'cash',
        'discount'
    ];

    /**
     * Attributes to be appended.
     *
     * @var array
     */
    protected $appends = [
        'quantity'
    ];

    /**
     * Accessor for quantity attribute.
     *
     * @return void
     */
    public function getQuantityAttribute()
    {
        return $this->cartItems->sum('quantity');
    }

    /**
     * Attributes to be set by default when creating an instance of the model.
     *
     * @var array $attributes
     */
    protected $attributes = [
        'payment_type' => CartPaymentType::CASH,
        'state' => CartState::DRAFT,
        'trucking_state' => TruckingState::IN_PROGRESS,
    ];

    /**
     * Cast the specified attributes to their other data types.
     *
     * @var array $enumCasts
     */
    protected $enumCasts = [
        'payment_type' => CartPaymentType::class,
        'state' => CartState::class,
        'trucking_state' => TruckingState::class,
    ];

    /**
     * Get the customer that owns the cart.
     *
     * @return void
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the user that owns the user.
     *
     * @return void
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the cart items of the cart.
     *
     * @return void
     */
    public function cartItems($searchQuery = '')
    {
        return $this->hasMany(CartItem::class)
                    ->where(function($query) use($searchQuery) {
                        $query->where('quantity', 'LIKE' . '%' . $searchQuery . '%')
                            ->orWhereHas('medicine', function($query) use($searchQuery) {
                                $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                            });
                    });
    }

    /**
     * Local scope for filtering carts by payment type.
     *
     * @param $query
     * @param string $paymentType
     * @return void
     */
    public function scopeFilterByPaymentType($query, $paymentType = 'All')
    {
        return $query->when(in_array($paymentType, [CartPaymentType::TRUCKING(), CartPaymentType::CREDIT()]), function($query) use($paymentType) {
            $query->wherePaymentType($paymentType);
        })->where('payment_type', '!=', CartPaymentType::CASH())->where('gross_sales', '!=', null)->orderBy('created_at');
    }
}
