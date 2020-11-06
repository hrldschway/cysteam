<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\CartState;
use BenSampo\Enum\Traits\CastsEnums;
use App\Enums\ModeOfPayment;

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

    protected $attributes = [
        'payment_type' => ModeOfPayment::CASH,
        'state' => CartState::DRAFT
    ];

    protected $enumCasts = [
        'payment_type' => ModeOfPayment::class,
        'state' => CartState::class,
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
