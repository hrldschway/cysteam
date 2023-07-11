<?php

namespace App\Traits;

use App\Enums\UnitOfMeasurement;
use App\Models\AdjustmentRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use App\Models\Size;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Services\Accounting\AccountingTransactionService;

trait Receiptable
{
    protected function generateReceiptFromCart(Cart $cart, $recentlyCreated)
    {
        $attributes = array_merge(['cart_id' => $cart->id], collect($cart->getAttributes())->except('id')->toArray());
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

        if ($recentlyCreated) {
            $receipt->is_first_receipt = true;
        }

        $receipt->save();

        return $receipt;
    }

    protected function generateReceiptItem(CartItem $cartItem, Receipt $receipt, Size $size = null)
    {
        if ($cartItem->quantity == 0) {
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
                    'receipt_date' => $cartItem->receipt_date
                ]
            );

            $receiptItem = new ReceiptItem($attributes);
            $receiptItem->save();

            return;
        }

        if ($size) {
            $sizeCost = $size->quantity * $cartItem->cost;
            $grossProfit = $size->total_quantity * $cartItem->unit_gross_profit;
            $discount = $size->total_quantity * $cartItem->unit_discount;
            $costOfSales = $size->total_quantity * $cartItem->cost;
            $totalAmount =  $size->total_quantity * $cartItem->unit_price_with_discount;

            $attributes = array_merge(
                $cartItem->getAttributes(),
                [
                    'receipt_id' => $receipt->id,
                    'size_quantity' => $size->quantity,
                    'cost' => $sizeCost,
                    'unit_of_measurement' => $size->unit_of_measurement,
                    'gross_profit' => $grossProfit,
                    'discount' => $discount,
                    'quantity' => $size->pivot->total,
                    'cost_of_sales' => $costOfSales,
                    'total_amount' => $totalAmount,
                    'receipt_date' => $cartItem->receipt_date
                ]
            );

            $receiptItem = new ReceiptItem($attributes);
            $receiptItem->save();
        } else {
            $grossProfit = $cartItem->quantity_by_piece * $cartItem->unit_gross_profit;
            $discount = $cartItem->quantity_by_piece * $cartItem->unit_discount;
            $costOfSales = $cartItem->quantity_by_piece * $cartItem->cost;
            $totalAmount =  $cartItem->quantity_by_piece * $cartItem->unit_price_with_discount;

            if ($cartItem->quantity_by_piece) {
                $attributes = array_merge(
                    $cartItem->getAttributes(),
                    [
                        'receipt_id' => $receipt->id,
                        'size_quantity' => 1,
                        'unit_of_measurement' => UnitOfMeasurement::PIECE,
                        'gross_profit' => $grossProfit,
                        'discount' => $discount,
                        'cost_of_sales' => $costOfSales,
                        'quantity' => $cartItem->quantity_by_piece,
                        'total_amount' => $totalAmount,
                        'cost' => $cartItem->cost ?? 0,
                        'receipt_date' => $cartItem->receipt_date
                    ]
                );

                $receiptItem = new ReceiptItem($attributes);
                $receiptItem->save();
            }
        }
    }

    public function generateReceipt(Cart $cart, $recentlyCreated = false, $receiptableModel = null)
    {
        if (
            !$cart->is_updated && !$recentlyCreated && !app()->runningInConsole()
            && $receiptableModel && get_class($receiptableModel) != AdjustmentRequest::class
        ) {
            return response()->json([
                'type' => 'status',
                'message' => 'Make changes first before generating receipt.',
            ]);
        }

        try {
            DB::beginTransaction();
            $receipt = $this->generateReceiptFromCart($cart, $recentlyCreated);

            if ($receiptableModel && $receiptableModel instanceof Model) {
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

            $cart->is_updated = false;
            $cart->save();

            $accountingTransactionService = new AccountingTransactionService;
            $accountingTransactionService->create($cart, 'create', $cart->receipt_date);

            DB::commit();
            if (!$recentlyCreated && !app()->runningInConsole()) {
                return response()->json([
                    'type' => 'status',
                    'message' => 'The receipt was generated.'
                ]);
            }
        } catch (\Throwable $th) {
            if (!$recentlyCreated && !app()->runningInConsole()) {
                return response()->json([
                    'type' => 'status',
                    'message' => 'Something went wrong when generating receipt.'
                ]);
            }
            throw $th;
        }
    }
}
