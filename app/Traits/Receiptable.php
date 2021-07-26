<?php

namespace App\Traits;

use App\Enums\UnitOfMeasurement;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

trait Receiptable
{
    protected function generateReceiptItem(CartItem $cartItem, Receipt $receipt, $size = 'piece')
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
                ]
            );

            $receiptItem = new ReceiptItem($attributes);
            $receiptItem->save();

            return;
        }

        if($size == 'piece') {
            $grossProfit = $cartItem->quantity_by_piece * $cartItem->unit_gross_profit;
            $discount = $cartItem->quantity_by_piece * $cartItem->unit_discount;
            $costOfSales = $cartItem->quantity_by_piece * $cartItem->cost;
            $totalAmount =  $cartItem->quantity_by_piece * $cartItem->unit_price_with_discount;

            if($cartItem->quantity_by_piece) {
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
                    ]
                );
                
                $receiptItem = new ReceiptItem($attributes);
                $receiptItem->save();
            }
        } else {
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
                ]
            );
            $receiptItem = new ReceiptItem($attributes);
            $receiptItem->save();
        }
    }

    public function generateReceipt(Cart $cart, $recentlyCreated = false, $receiptableModel = null)
    {
        if(!$cart->is_updated && !$recentlyCreated) {
            request()->session()->flash('status', 'Make changes first before generating receipt.');
            return redirect()->back();
        }
        
        try {
            DB::beginTransaction();

            $attributes = array_merge(['cart_id' => $cart->id], $cart->getAttributes());
            $receipt = new Receipt($attributes);
            $recentlyCreated ? $receipt->is_first_receipt = true : null;
            $receipt->save();
            
            if($receiptableModel && $receiptableModel instanceof Model) {
                $receiptableModel->receipt()->save($receipt);
            }

            foreach($cart->cartItems as $cartItem) {
                if($cartItem->quantity_by_piece) {
                    $this->generateReceiptItem($cartItem, $receipt);
                }

                foreach($cartItem->sizes as $size) {
                    $this->generateReceiptItem($cartItem, $receipt, $size);
                }              
            }

            $cart->is_updated = false;
            $cart->save();

            DB::commit();
            if(!$recentlyCreated) {
                request()->session()->flash('status', 'The receipt was generated.');
                return redirect()->back();
            }
        } catch(\Throwable $th) {
            if(!$recentlyCreated) {
                request()->session()->flash('status', 'Something went wrong when generating receipt.');
                return redirect()->back();
            }
        }
    }
}
