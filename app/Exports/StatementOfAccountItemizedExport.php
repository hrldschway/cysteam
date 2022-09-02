<?php

namespace App\Exports;

use App\Enums\UnitOfMeasurement;
use App\Models\Cart;
use App\Models\Collection;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection as SupportCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StatementOfAccountItemizedExport implements FromCollection, WithHeadings, ShouldAutoSize, ShouldQueue
{
    use Exportable;

    public Collection $collection;

    public $state;

    public $startDate, $endDate;

    public function forCollection(Collection $collection)
    {
        $this->collection = $collection;
        return $this;
    }

    public function forState(?string $state)
    {
        $this->state = $state;
        return $this;
    }

    public function forDates(?string $startDate, ?string $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        return $this;
    }

    public function getCollectionTransactionItems(): SupportCollection
    {
        $cartIds = $this->collection->collectionTransactions()
            ->select('source_id')->where('source_type', Cart::class)
            ->pluck('source_id');

        $transactionItems = collect();

        foreach ($carts = Cart::whereIn('id', $cartIds)->get() as $cart) {
            $receiptNo = collect([$cart->dr_number, $cart->si_number, $cart->po_number])
                ->filter(function ($value) {
                    return $value;
                })->first();

            $receiptDate = collect([Carbon::parse($cart->receipt_date)->format('F j, Y'), $cart->created_at->format('F j, Y')])
                ->filter(function ($value) {
                    return $value;
                })->first();

            foreach ($cartItems = $cart->cartItems()->select(
                'id',
                'cart_id',
                'item_id',
                'booking_item_id',
                'quantity',
                'price',
                'item_discount',
                'is_item_discount_percentage'
            )->get() as $cartItem) {
                foreach ($cartItem->sizes as $key => $cartItemSize) {
                    if ($key != 0) {
                        $receiptNo = null;
                    }

                    $transactionItems->push([
                        'date' => $receiptDate,
                        'receipt_no' => $receiptNo,
                        'description' => object_get($cartItem->item, 'name'),
                        'quantity' => object_get($cartItemSize->pivot, 'total'),
                        'unit' => $cartItemSize->unit_of_measurement,
                        'unit_price' => number_format(floatval($cartItem->unit_price_with_discount), 2),
                        'amount' => number_format(floatval($cartItemSize->total_quantity * $cartItem->unit_price_with_discount), 2)
                    ]);
                }

                if ($cartItem->sizes()->exists()) {
                    $receiptNo = null;
                }

                if ($cartItem->quantity_by_piece) {
                    $transactionItems->push([
                        'date' => $receiptDate,
                        'receipt_no' => $receiptNo,
                        'description' => object_get($cartItem->item, 'name'),
                        'quantity' => $cartItem->quantity_by_piece,
                        'unit' => UnitOfMeasurement::PIECE,
                        'unit_price' => number_format(floatval($cartItem->unit_price_with_discount), 2),
                        'amount' => number_format(floatval($cartItem->quantity_by_piece * $cartItem->unit_price_with_discount), 2)
                    ]);
                }
            }
        }

        return $transactionItems;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection(): SupportCollection
    {
        return $this->getCollectionTransactionItems();
    }

    public function headings(): array
    {
        return [
            'DATE',
            'DR NO.',
            'DESCRIPTION',
            'QTY',
            'UNIT',
            'UNIT PRICE',
            'AMOUNT',
        ];
    }
}
