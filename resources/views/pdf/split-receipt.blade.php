<!DOCTYPE html>
<html>

<head>
    <title>
        Split Receipt for {{ $receipt->reference_number }}
    </title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        * {
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            font-size: 12px;
        }

        table,
        td,
        th {
            border: 1px solid black;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        th {
            font-weight: normal;
            font-size: 10px;
        }

        td {
            font-weight: normal;
            font-size: 10px;
        }

        .d-block {
            display: block;
        }

        .d-inline {
            display: inline;
        }

        .d-inline-block {
            display: inline-block;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: start;
        }

        .text-right {
            text-align: right;
        }

        .blank-space {
            line-height: 3;
        }

        .font-bold {
            font-weight: bold;
        }

        .page-break {
            page-break-after: always;
        }

        .no-border {
            border: 0;
        }

        .receipt-info {
            font-size: 12px;
        }

    </style>
</head>

<body>
    @foreach ($receiptItems->chunk(object_get($splitReceiptPerPage, 'content', 5)) as $receiptItemChunk)
        <div class="@if (!$loop->last) page-break @endif">
            <table>
                <thead>
                    <tr>
                        <th class="text-center" style="width: 10%">
                            Item Code.
                        </th>
                        <th class="text-center" style="width: 35%">
                            Product Description
                        </th>
                        <th class="text-center" style="width: 8%">
                            UOM
                        </th>
                        <th class="text-center" style="width: 10%">
                            Qty
                        </th>
                        <th class="text-center" style="width: 10%">
                            Unit Price
                        </th>
                        <th class="text-center" style="width: 12%">
                            Discount
                        </th>
                        <th class="text-center" style="width: 15%">
                            Amount
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($receiptItemChunk as $receiptItem)
                        <tr>
                            <td class="text-left" style="width: 10%">
                                {{ object_get($receiptItem->item, 'item_code', null) }}
                            </td>
                            <td class="text-left" style="width: 35%">
                                <span>{{ $receiptItem->item_with_brand }}</span>
                                @if ($receiptItem->bookingItem)
                                    @foreach ($receiptItem->bookingItem->cartItem->inventories as $inventory)
                                        @foreach ($inventory->lots as $lot)
                                            <span class="text-muted text-md">{{ $lot->lot_number }}
                                                ({{ $lot->expiration_date }})</span>
                                        @endforeach
                                    @endforeach
                                @endif
                            </td>
                            <td class="text-center" style="width: 8%">
                                {{ $receiptItem->unit_of_measurement }}
                            </td>
                            <td class="text-center" style="width: 10%">
                                {{ $receiptItem->quantity }}
                            </td>
                            <td class="text-right" style="width: 10%">
                                {{ number_format($receiptItem->price_with_tax, 2) }}
                            </td>
                            <td class="text-center" style="width: 12%">
                                @if ($receiptItem->is_item_discount_percentage)
                                    {{ $receiptItem->discount_display }}
                                @else
                                    {{ number_format($receiptItem->discount_display * $receiptItem->total_quantity, 2) }}
                                @endif
                            </td>
                            <td class="text-right" style="width: 15%">
                                {{ number_format($receiptItem->total_quantity * $receiptItem->unit_price_with_discount, 2) }}
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="4" class="no-border"></td>
                        <td class="text-right receipt-info no-border" colspan="2">
                            Gross Amount:
                        </td>
                        <td class="text-right receipt-info no-border">
                            {{ number_format($receiptItemChunk->sum('gross_amount'), 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4" class="no-border"></td>
                        <td class="text-right receipt-info no-border" colspan="2">
                            Less Discount:
                        </td>
                        <td class="text-right receipt-info no-border">
                            {{ number_format($receiptItemChunk->sum('discount_amount'), 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4" class="no-border"></td>
                        <td class="text-right receipt-info no-border" colspan="2">
                            Net Sales:
                        </td>
                        <td class="text-right receipt-info no-border">
                            {{ number_format($receiptItemChunk->sum('net_sales'), 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4" class="no-border"></td>
                        <td class="text-right receipt-info no-border" colspan="2">
                            VAT Sales:
                        </td>
                        <td class="text-right receipt-info no-border">
                            {{ number_format($receiptItemChunk->sum('vatable_sales'), 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4" class="no-border"></td>
                        <td class="text-right receipt-info no-border" colspan="2">
                            VAT Exempt Sale:
                        </td>
                        <td class="text-right receipt-info no-border">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4" class="no-border"></td>
                        <td class="text-right receipt-info no-border" colspan="2">
                            Zero-Rated Sale:
                        </td>
                        <td class="text-right receipt-info no-border">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4" class="no-border"></td>
                        <td class="text-right receipt-info no-border" colspan="2">
                            VAT Amount:
                        </td>
                        <td class="text-right receipt-info no-border">
                            {{ number_format($receiptItemChunk->sum('vat_amount'), 3) }}
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4" class="no-border"></td>
                        <td class="text-right receipt-info no-border" colspan="2">
                            Total Amount:
                        </td>
                        <td class="text-right receipt-info no-border">
                            {{ number_format($receiptItemChunk->sum('total_sales'), 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endforeach
</body>

</html>
