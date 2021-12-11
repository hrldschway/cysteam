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

    </style>
</head>

<body>
    @foreach ($receiptItems->chunk(5) as $receiptItemChunk)
        <div class="text-center">
            <span class="d-block">Republic of the Philippines</span>
            <span class="d-block">Province of Palawan</span>
            <span class="d-block">Municipality of Dr. Jose P. Rizal</span>
            <span class="d-block">MUNICIPAL BUDGET OFFICE</span>
            <span class="d-block blank-space font-bold">
                Accounting Report
            </span>
        </div>

        <div class="page-break">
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
                                            <span class="text-muted text-md">{{ $lot->lot_number }} ({{ $lot->expiration_date }})</span>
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
                                @if($receiptItem->is_item_discount_percentage)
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
                </tbody>
            </table>
        </div>
    @endforeach

</body>

</html>
