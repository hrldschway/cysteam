<?php

namespace App\Services\Checkout;

use App\Models\Cart;
use App\Enums\CartState;
use App\Enums\PosState;
use App\Enums\CartModule;
use App\Enums\CartPaymentType;
use App\Models\User;
use App\Services\Cart\CustomerService;
use App\Services\Cart\CartItemService;
use App\Services\Payments\PaymentService;
use App\Services\Accounting\AccountingTransactionService;
use App\Services\Cart\ReceiptService;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CartProcessingService
{
  protected CustomerService $customerService;
  protected CartItemService $cartItemService;
  protected PaymentService $paymentService;
  protected ReceiptService $receiptService;

  public function __construct(
    CustomerService $customerService,
    CartItemService $cartItemService,
    PaymentService $paymentService,
    ReceiptService $receiptService
  ) {
    $this->customerService = $customerService;
    $this->cartItemService = $cartItemService;
    $this->paymentService = $paymentService;
    $this->receiptService = $receiptService;
  }

  /**
   * Process the cart data and create a new cart or update an existing one.
   *
   * @param array $cart
   * @return \App\Models\Cart
   */
  public function process(array $cart): Cart
  {
    return DB::transaction(function () use ($cart) {
      $newCart = new Cart();
      $newCart->user_id = $cart['user_id'];

      $user = User::find($cart['user_id']);
      $newCart->salesperson_id = $user->salesperson->id ?? null;
      $newCart->salesman_id = $cart['user_id'];

      if (isset($cart['customer'])) {
        $customer = $this->customerService->resolve($cart);
        $newCart->customer_id = $customer->id ?? null;
      } elseif (isset($cart['customer_id'])) {
        $newCart->customer_id = $cart['customer_id'];
      }

      $this->mapCartDetails($newCart, $cart);

      $newCart->save();

      $this->customerService->updateCustomerPoints($newCart);

      $items = $this->cartItemService->createItems($cart['items'], $newCart);

      $this->finalizeCart($newCart, $cart, $items);

      if ($newCart->payment_type === CartPaymentType::CREDIT) {
        $this->paymentService->processCreditCollection($cart, $newCart);
      }

      app(AccountingTransactionService::class)->create($newCart, 'create', $newCart->receipt_date);

      return $newCart;
    });
  }

  protected function mapCartDetails(Cart $newCart, array $cart): void
  {
    $newCart->trucking_id = $cart['trucking_id'] ?? null;
    $newCart->reference_number = $cart['reference_number'] ?? $this->getCartReferenceSequenceNumber($cart['reference_number']);
    $newCart->receipt_date = Carbon::parse($cart['receipt_date'])->format('Y-m-d H:i:s');
    $newCart->payment_type = $cart['payment']['payment_type'] ?? $cart['payment']['type'];
    $newCart->latitude = $cart['latitude'] ?? null;
    $newCart->longitude = $cart['longitude'] ?? null;

    switch ($newCart->payment_type) {
      case CartPaymentType::CASH:
        $newCart->cash = (float) $cart['payment']['amount'];
        $newCart->change = (float) ($cart['payment']['change'] ?? 0);
        break;
      case CartPaymentType::CHEQUE:
        $newCart->bank = $cart['payment']['bank_name'];
        $newCart->cheque = $cart['payment']['check_number'];
        $newCart->cash = (float) $cart['payment']['amount'];
        break;
      case CartPaymentType::CREDIT:
        $newCart->cash = 0;
        $newCart->change = 0;
        break;
      default:
        $newCart->cash = (float) $cart['payment']['amount'];
        $newCart->change = (float) ($cart['payment']['change'] ?? 0);
        break;
    }

    $newCart->service_charge_amount = Arr::get($cart['sales'], 'service_charge');
    $newCart->gross_amount = (float) $cart['sales']['gross_amount'];
    $newCart->total_sales = (float) $cart['sales']['total_sales'];

    $newCart->vat_amount = 0;
    $newCart->vatable_sales = 0;
    if ((int) config('company.vatable', 0) === 1) {
      $newCart->vat_amount = (float) $cart['sales']['vat_amount'];
      $newCart->vatable_sales = (float) $cart['sales']['total_sales'] - $cart['sales']['vat_amount'];
    }

    $newCart->shipping_method = Arr::get($cart, 'shipping_method');
    $newCart->state = CartState::DRAFT;
    $newCart->pos_state = PosState::VALIDATION;
    $newCart->module = CartModule::POS_APP;

    if (!empty($cart['payment']['split_payments'])) {
      $newCart->split_payments = json_encode($cart['payment']['split_payments']);
    }

    $newCart->data = json_encode($cart);
    $newCart->points = max((float) Arr::get($cart, 'points', 0), 0);
    $newCart->redeemed_reward_points = (float) Arr::get($cart, 'sales.redeemed_reward_points', 0);
    $newCart->redeemed_reward_point_amount = (float) Arr::get($cart, 'sales.redeemed_reward_point_amount', 0);
  }

  protected function finalizeCart(Cart $cart, array $originalCart, array $items): void
  {
    $cart->discount = $originalCart['sales']['discount'] ?? 0;
    $cart->cost_of_sales = collect($items)->sum('cost_of_sales');
    $cart->total_item_discount = collect($items)->sum('discount');
    $cart->gross_profit = $cart->total_sales - $cart->cost_of_sales;
    $cart->pos_state = PosState::COMPLETED;
    $cart->state = CartState::COMPLETED;
    $cart->reward_synced = false;
    $cart->save();

    $this->receiptService->generateReceipt($cart, true);
  }

  protected function getCartReferenceSequenceNumber($referenceNumber): string
  {
    preg_match('/\d{8}/', $referenceNumber, $matches);
    $referenceDate = Carbon::parse($matches[0])->format('Y-m-d');

    $totalRecord = Cart::selectRaw('COUNT(*) AS total')
      ->whereDate('created_at', $referenceDate)->value('total');

    return $referenceNumber . '-' . $totalRecord;
  }
}
