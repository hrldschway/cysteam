<?php

namespace App\Http\Resources\v2;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;

class CartResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
   */
  public function toArray($request)
  {
    $receipt = $this->receipts()->latest()->first();

    return [
      'id' => $this->id,
      'customer' => DB::table('customers')
        ->where('id', $this->customer_id)
        ->select(
          'id',
          DB::raw("CASE 
              WHEN name IS NOT NULL AND name != '' THEN name
              ELSE CONCAT_WS(' ', first_name, middle_name, last_name)
          END AS name"),
          'company',
          'contact_number',
          'email',
        )
        ->first(),
      'reference_number' => $this->reference_number,
      'payment_type' => $this->payment_type,
      'bank' => $this->bank,
      'cheque' => $this->cheque,
      'cash' => (float) $this->cash,
      'change' => (float) $this->change,
      'total_item_discount' => (float) $this->total_item_discount,
      'sales_discount' => (float) $this->sales_discount,
      'discount' => (float) $this->discount,
      'shipping_method' => $this->shipping_method,
      'ship_to' => $this->ship_to,
      'delivery_charge' => (float) $this->delivery_charge,
      'service_charge_amount' => (float) $this->service_charge_amount,
      'vatable_sales' => (float) $this->vatable_sales,
      'vat_amount' => (float) $this->vat_amount,
      'total_sales' => (float) $this->total_sales,
      'gross_profit' => (float) $this->gross_profit,
      'cost_of_sales' => (float) $this->cost_of_sales,
      'si_number' => $this->when($this->si_number, $this->si_number),
      'dr_number' => $this->when($this->dr_number, $this->dr_number),
      'po_number' => $this->when($this->po_number, $this->po_number),
      'receipt_date' => $this->receipt_date,
      'cart_items' => CartItemResource::collection($this->cartItems),
      'receipt_items' => $receipt ? ReceiptItemResource::collection($receipt->receiptItems) : null,
    ];
  }
}
