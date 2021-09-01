<?php declare(strict_types = 1);

namespace App\Observers;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Cart;
use App\Traits\CollectionTrait;
use App\Enums\CollectionTransactionType;

class CartObserver
{
    use CollectionTrait;

    public function created(Cart $cart)
    {
        if ($cart->customer && $cart->payment_type == "Credit") {
            $this->collectionTransaction($cart, $cart->customer, CollectionTransactionType::ADD(), $cart->total_sales);
            $this->setCartDueDate($cart);
        }
    }
}
