<?php declare(strict_types = 1);

namespace App\Services\NewPos;

use App\Enums\AccountType;
use App\Enums\UserRole;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ChartOfAccount;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class CartWithItemService
{
    public function saveCart($cartWithItemData)
    {
        $cart = new Cart();
        $cart->user_id = Arr::get($cartWithItemData, 'cart.user_id');
        $cart->customer_id = Arr::get($cartWithItemData, 'cart.customer_id');
        $cart->salesperson_id = Arr::get($cartWithItemData, 'cart.salesperson_id');
        $cart->payment_type = Arr::get($cartWithItemData, 'cart.payment_type');
        $cart->cash = Arr::get($cartWithItemData, 'cart.cash');
        $cart->change = Arr::get($cartWithItemData, 'cart.change');
        $cart->total_item_discount = Arr::get($cartWithItemData, 'cart.total_item_discount');
        $cart->discount = Arr::get($cartWithItemData, 'cart.discount');
        $cart->gross_amount = Arr::get($cartWithItemData, 'cart.gross_amount');
        $cart->vatable_sales = Arr::get($cartWithItemData, 'cart.vatable_sales');
        $cart->vat_amount = Arr::get($cartWithItemData, 'cart.vat_amount');
        $cart->total_sales = Arr::get($cartWithItemData, 'cart.total_sales');
        $cart->state = Arr::get($cartWithItemData, 'cart.state');
        $cart->reference_number = Arr::get($cartWithItemData, 'cart.reference_number');
        $cart->is_paid = Arr::get($cartWithItemData, 'cart.is_paid');
        $cart->bank = Arr::get($cartWithItemData, 'cart.bank');
        $cart->cheque = Arr::get($cartWithItemData, 'cart.cheque');
        $cart->sales_discount = Arr::get($cartWithItemData, 'cart.sales_discount');
        $cart->is_sales_discount_percentage = Arr::get($cartWithItemData, 'cart.is_sales_discount_percentage');
        $cart->remarks = Arr::get($cartWithItemData, 'cart.remarks');
        $cart->description = Arr::get($cartWithItemData, 'cart.description');
        $cart->dr_number = Arr::get($cartWithItemData, 'cart.dr_number');
        $cart->si_number = Arr::get($cartWithItemData, 'cart.si_number');
        $cart->due_date_at = Arr::get($cartWithItemData, 'cart.due_date_at');
        $cart->receipt_date = Arr::get($cartWithItemData, 'cart.receipt_date');
        $cart->delivery_date = Arr::get($cartWithItemData, 'cart.delivery_date');
        $cart->shipping_method = Arr::get($cartWithItemData, 'cart.shipping_method');
        $cart->save();

        $this->saveCartItems($cart, $cartWithItemData);

        return $cart;
    }

    public function saveCartItems($cart, $cartWithItemData)
    {
        if (isset($cartWithItemData['cart_items']) && is_array($cartWithItemData['cart_items'])) {
            foreach ($cartWithItemData['cart_items'] as $cartItemData) {
                $cartItem = new CartItem();
                $cartItem->cart_id = $cart->id;
                $cartItem->item_id = Arr::get($cartItemData, 'item_id');
                $cartItem->quantity = Arr::get($cartItemData, 'quantity');
                $cartItem->price = Arr::get($cartItemData, 'price');
                $cartItem->discount = Arr::get($cartItemData, 'discount');
                $cartItem->final_price = Arr::get($cartItemData, 'final_price');
                $cartItem->item_discount = Arr::get($cartItemData, 'item_discount');
                $cartItem->is_item_discount_percentage = Arr::get($cartItemData, 'is_item_discount_percentage');
                $cartItem->receipt_date = Arr::get($cartItemData, 'receipt_date');
                $cartItem->total_amount = Arr::get($cartItemData, 'total_amount');
                $cartItem->save();
                
                if (isset($cartItemData['sizes']) && is_array($cartItemData['sizes'])) {
                    $sizes = [];
                    foreach ($cartItemData['sizes'] as $sizeData) {
                        $sizes[$sizeData['id']] = ['total' => $sizeData['pivot_total']];
                    }
                    $cartItem->sizes()->attach($sizes);
                }
            }
        }
    }

    public function processAndStore(array $cartWithItemData)
    {
        try {
            DB::beginTransaction();
            $cart = $this->saveCart($cartWithItemData);
            DB::commit();
            return $cart;
          } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
          }
    }
}
