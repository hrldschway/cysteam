<?php

namespace App\Services\Cart;

use App\Enums\UnitOfMeasurement;
use App\Models\{
  AdjustmentRequest,
  Cart,
  CartItem,
  Receipt,
  Size
};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Services\Accounting\AccountingTransactionService;
use Illuminate\Http\JsonResponse;

class ReceiptService
{
  protected AccountingTransactionService $accountingTransactionService;

  public function __construct(AccountingTransactionService $accountingTransactionService)
  {
    $this->accountingTransactionService = $accountingTransactionService;
  }

  protected function generateReceiptFromCart(Cart $cart, bool $recentlyCreated): Receipt
  {
    $attributes = array_merge(
      ['cart_id' => $cart->id],
      collect($cart->getAttributes())->except('id')->toArray()
    );

    $receipt = new Receipt($attributes);
    $receipt->sales_discount = $attributes['sales_discount'] ?? 0;
    $receipt->is_sales_discount_percentage = $attributes['is_sales_discount_percentage'] ?? 0;
    $receipt->discount = $attributes['discount'] ?? 0;
    $receipt->delivery_charge = $attributes['delivery_charge'] ?? 0;
    $receipt->gross_amount = $attributes['gross_amount'] ?? 0;
    $receipt->vatable_sales = $attributes['vatable_sales'] ?? 0;
    $receipt->vat_amount = $attributes['vat_amount'] ?? 0;
    $receipt->total_sales = $attributes['total_sales'] ?? 0;
    $receipt->gross_profit = $attributes['gross_profit'] ?? 0;
    $receipt->cost_of_sales = $attributes['cost_of_sales'] ?? 0;
    $receipt->is_first_receipt = $recentlyCreated;

    $receipt->save();

    return $receipt;
  }

  protected function generateReceiptItem(CartItem $cartItem, Receipt $receipt, ?Size $size = null): void
  {
    if ($cartItem->quantity === 0) {
      $attributes = array_merge(
        $cartItem->getAttributes(),
        [
          'receipt_id' => $receipt->id,
          'size_quantity' => 0,
          'unit_of_measurement' => UnitOfMeasurement::PIECE,
          'gross_profit' => 0,
          'discount' => 0,
          'cost_of_sales' => 0,
          'quantity' => 0,
          'total_amount' => 0,
          'receipt_date' => $cartItem->receipt_date,
        ]
      );

      $receipt->receiptItems()->create($attributes);
      return;
    }

    if ($size !== null) {
      $receipt->receiptItems()->create(array_merge(
        $cartItem->getAttributes(),
        [
          'receipt_id' => $receipt->id,
          'size_quantity' => $size->quantity,
          'cost' => $size->quantity * $cartItem->cost,
          'unit_of_measurement' => $size->unit_of_measurement,
          'gross_profit' => $size->total_quantity * $cartItem->unit_gross_profit,
          'discount' => $size->total_quantity * $cartItem->unit_discount,
          'quantity' => $size->pivot->total,
          'cost_of_sales' => $size->total_quantity * $cartItem->cost,
          'total_amount' => $size->total_quantity * $cartItem->unit_price_with_discount,
          'receipt_date' => $cartItem->receipt_date,
        ]
      ));
      return;
    }

    if ($cartItem->quantity_by_piece > 0) {
      $receipt->receiptItems()->create(array_merge(
        $cartItem->getAttributes(),
        [
          'receipt_id' => $receipt->id,
          'size_quantity' => 1,
          'unit_of_measurement' => UnitOfMeasurement::PIECE,
          'gross_profit' => $cartItem->quantity_by_piece * $cartItem->unit_gross_profit,
          'discount' => $cartItem->quantity_by_piece * $cartItem->unit_discount,
          'cost_of_sales' => $cartItem->quantity_by_piece * $cartItem->cost,
          'quantity' => $cartItem->quantity_by_piece,
          'total_amount' => $cartItem->quantity_by_piece * $cartItem->unit_price_with_discount,
          'cost' => $cartItem->cost ?? 0,
          'receipt_date' => $cartItem->receipt_date,
        ]
      ));
    }
  }

  public function generateReceipt(
    Cart $cart,
    bool $recentlyCreated = false,
    ?Model $receiptableModel = null
  ): ?JsonResponse {
    if (
      !$cart->is_updated &&
      !$recentlyCreated &&
      !app()->runningInConsole() &&
      $receiptableModel &&
      get_class($receiptableModel) !== AdjustmentRequest::class
    ) {
      return response()->json([
        'type' => 'status',
        'message' => 'Make changes first before generating receipt.',
      ]);
    }

    DB::beginTransaction();

    try {
      $receipt = $this->generateReceiptFromCart($cart, $recentlyCreated);

      if ($receiptableModel instanceof Model) {
        $receiptableModel->receipt()->save($receipt);
      }

      foreach ($cart->cartItems as $cartItem) {
        foreach ($cartItem->sizes as $size) {
          $this->generateReceiptItem($cartItem, $receipt, $size);
        }

        if ($cartItem->quantity_by_piece) {
          $this->generateReceiptItem($cartItem, $receipt);
        }
      }

      $cart->update(['is_updated' => false]);

      $this->accountingTransactionService->create(
        $cart,
        'create',
        $cart->receipt_date
      );

      DB::commit();

      if (!$recentlyCreated && !app()->runningInConsole()) {
        return response()->json([
          'type' => 'status',
          'message' => 'The receipt was generated.',
        ]);
      }

      return null;
    } catch (\Throwable $th) {
      DB::rollBack();

      if (!$recentlyCreated && !app()->runningInConsole()) {
        return response()->json([
          'type' => 'status',
          'message' => 'Something went wrong when generating receipt.',
        ]);
      }

      throw $th;
    }
  }
}
