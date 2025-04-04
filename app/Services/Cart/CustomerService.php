<?php

namespace App\Services\Cart;

use App\Models\Customer;
use App\Models\Cart;
use Illuminate\Support\Arr;

class CustomerService
{
  /**
   * Resolve the customer from the cart data.
   *
   * @param array $cart
   * @return Customer|null
   */
  public function resolve(array $cart): ?Customer
  {
    $customer = Customer::where('name', $cart['customer']['name'])->first();

    if (!$customer) {
      $customer = new Customer();
      $customer->name = Arr::get($cart, 'customer.name');
      $customer->contact_number = Arr::get($cart, 'customer.contact_number');
      $customer->save();
    }

    return $customer;
  }

  /**
   * Map the cart points to the Customer.
   *
   * @param Cart $cart
   * @param array $cartData
   */
  public function updateCustomerPoints(Cart $cart): void
  {
    if ($customer = $cart->customer) {
      $customer->increment('points', $cart->points);
      $customer->decrement('points', $cart->redeemed_reward_points);
    }
  }
}
