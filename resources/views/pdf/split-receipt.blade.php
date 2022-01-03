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
            padding: 4px;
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
            border: none;
        }

        .receipt-info {
            font-size: 12px;
        }

        .mt-20 {
            margin-top: 90px;
        }

        .mb-10 {
            margin-bottom: 20px;
        }

        .mt-sales {
            margin-top: 35px;
        }
        
        .blank-space {
            line-height: 25px;
        }

        .text-lg {
            font-size: 14px;
        }
    </style>
</head>

<body>
    {{-- <table class="no-border mt-20">
        <tbody>
            <tr class="no-border">
                <td colspan="6" class="text-right no-border" style="width: 100%">
                    {{ Carbon\Carbon::parse($receipt->receipt_date)->format('F j, Y') }}
                </td>
            </tr>
            
            <tr class="no-border">
                <td class="no-border" style="width: 5%">&nbsp;</td>
                <td class="text-left no-border" style="width: 65%">
                    {{ object_get($receipt->customer, 'name', null) }}
                </td>

                <td class="no-border" style="width: 5%">&nbsp;</td>
                <td colspan="3" class="text-left no-border" style="width: 25%">
                    {{ object_get($receipt->customer, 'tin', null) }}
                </td>
            </tr>
            
            <tr class="no-border">
                <td class="no-border" style="width: 5%">&nbsp;</td>
                <td colspan="5" class="text-left no-border" style="width: 95%">
                    {{ object_get($receipt->customer, 'street', null) }}
                    @if ($receipt->customer && isset($receipt->customer->barangay))
                        {{ object_get($receipt->customer->barangay, 'name', null) }}
                        {{ object_get($receipt->customer->municipality, 'name', null) }}
                    @endif
                </td>
            </tr>

            <tr class="no-border">
                <td class="no-border" style="width: 5%">&nbsp;</td>
                <td class="text-left no-border" style="width: 55%">
                    Business Style
                </td>

                <td class="no-border" style="width: 5%">&nbsp;</td>
                <td class="text-left no-border" style="width: 15%">
                    Term
                </td>

                <td class="no-border" style="width: 5%">&nbsp;</td>
                <td class="text-left no-border" style="width: 15%">
                    PO-1923
                </td>
            </tr>

            <tr class="no-border">
                <td class="no-border" style="width: 8%">&nbsp;</td>
                <td class="text-left no-border" style="width: 62%">
                    OSCA/PWD ID-9323
                </td>

                <td class="no-border" style="width: 8%">&nbsp;</td>
                <td colspan="3" class="text-left no-border" style="width: 22%">
                    SC/PWD Signature
                </td>
            </tr>
        </tbody>
    </table> --}}

    {{-- <div class="text-center">
        <span class="d-block">Republic of the Philippines</span>
        <span class="d-block">Province of Palawan</span>
        <span class="d-block">Municipality of Dr. Jose P. Rizal</span>
        <span class="d-block">MUNICIPAL BUDGET OFFICE</span>
        <span class="d-block blank-space font-bold">
            Summary Transaction
        </span>
        <span class="text-center">
            Date: {{ Carbon\Carbon::parse($receipt->receipt_date)->format('F j, Y') }}
        </span>
    </div> --}}

    @foreach ($receiptItems->chunk(object_get($splitReceiptPerPage, 'content', 5)) as $receiptItemChunk)
        <table class="no-border mt-20 mb-10">
            <tbody>
                <tr class="no-border">
                    <td colspan="6" class="text-right no-border" style="width: 100%">
                        <span class="text-lg">
                            {{ Carbon\Carbon::parse($receipt->receipt_date)->format('F j, Y') }}
                        </span>
                    </td>
                </tr>
                
                <tr class="no-border">
                    <td class="no-border" style="width: 15%">&nbsp;</td>
                    <td class="text-left no-border" style="width: 55%">
                        <span class="text-md">
                            {{ object_get($receipt->customer, 'name', null) }}
                        </span>
                    </td>

                    <td class="no-border" style="width: 5%">&nbsp;</td>
                    <td colspan="3" class="text-center no-border" style="width: 25%">
                        <span class="text-md">
                            {{ object_get($receipt->customer, 'tin', null) }}
                        </span>
                    </td>
                </tr>
                
                <tr class="no-border">
                    <td class="no-border" style="width: 15%">&nbsp;</td>
                    <td colspan="5" class="text-left no-border" style="width: 85%">
                        <span class="text-md">
                            {{ object_get($receipt->customer, 'street', null) }}
                            @if ($receipt->customer && isset($receipt->customer->barangay))
                                {{ object_get($receipt->customer->barangay, 'name', null) }}
                                {{ object_get($receipt->customer->municipality, 'name', null) }}
                            @endif
                        </span>
                    </td>
                </tr>

                <tr class="no-border">
                    <td class="no-border" style="width: 20%">&nbsp;</td>
                    <td class="text-left no-border" style="width: 35%">
                        <span class="text-md">
                            Business Style
                        </span>
                    </td>

                    <td class="no-border" style="width: 5%">&nbsp;</td>
                    <td class="text-left no-border" style="width: 20%">
                        <span class="text-md">
                            Term
                        </span>
                    </td>

                    <td class="no-border" style="width: 5%">&nbsp;</td>
                    <td class="text-left no-border" style="width: 15%">
                        <span class="text-md">
                            PO-1923
                        </span>
                    </td>
                </tr>

                <tr class="no-border">
                    <td class="no-border" style="width: 15%">&nbsp;</td>
                    <td class="text-left no-border" style="width: 57%">
                        <span class="text-md">
                            OSCA/PWD ID-9323
                        </span>
                    </td>

                    <td class="no-border" style="width: 8%">&nbsp;</td>
                    <td colspan="3" class="text-center no-border" style="width: 20%">
                        <span class="text-md">
                        SC/PWD Signature
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="@if (!$loop->last) page-break @endif">
            <table class="no-border">
                {{-- <thead>
                    <tr>
                        <th class="text-center" style="width: 12%">
                            QTY.
                        </th>
                        <th class="text-center" style="width: 10%">
                            UNIT
                        </th>
                        <th class="text-center" style="width: 40%">
                            Description
                        </th>
                        <th class="text-center" style="width: 13%">
                            UNIT PRICE
                        </th>
                        <th class="text-center" style="width: 10%">
                            DISCOUNT
                        </th>
                        <th class="text-center" style="width: 15%">
                            Amount
                        </th>
                    </tr>
                </thead> --}}
                <tbody>
                    @foreach ($receiptItemChunk as $receiptItem)
                        {{-- <tr>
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
                        </tr> --}}

                        <tr class="no-border">
                            <td class="text-center no-border" style="width: 12%">
                                <span class="text-md">
                                    {{ $receiptItem->quantity }}
                                </span>
                            </td>

                            <td class="text-center no-border" style="width: 10%">
                                <span class="text-md">
                                    {{ $receiptItem->unit_of_measurement }}
                                </span>
                            </td>

                            <td class="text-left no-border" style="width: 40%">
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

                            <td class="text-right no-border" style="width: 13%">
                                {{ number_format($receiptItem->price_with_tax, 2) }}
                            </td>

                            <td class="text-center no-border" style="width: 10%">
                                @if ($receiptItem->is_item_discount_percentage)
                                    {{ $receiptItem->discount_display }}
                                @else
                                    {{ number_format($receiptItem->discount_display * $receiptItem->total_quantity, 2) }}
                                @endif
                            </td>

                            <td class="text-right no-border" style="width: 15%">
                                {{ number_format($receiptItem->total_quantity * $receiptItem->unit_price_with_discount, 2) }}
                            </td>
                        </tr>
                    @endforeach

                    @php
                        $remainingItems = 20 - object_get($splitReceiptPerPage, 'content', 5);
                    @endphp

                    @for ($i = 0; $i < $remainingItems; $i++)
                        <tr class="no-border">
                            <td class="text-center no-border" style="width: 12%">
                                &nbsp;
                            </td>

                            <td class="text-center no-border" style="width: 10%">
                                &nbsp;
                            </td>

                            <td class="text-left no-border" style="width: 40%">
                                &nbsp;
                            </td>

                            <td class="text-right no-border" style="width: 13%">
                                &nbsp;
                            </td>

                            <td class="text-center no-border" style="width: 10%">
                                &nbsp;
                            </td>

                            <td class="text-right no-border" style="width: 15%">
                                &nbsp;
                            </td>
                        </tr>
                    @endfor

                    {{-- <tr>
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
                    </tr> --}}
                </tbody>
            </table>
            
            <table class="no-border mt-sales">
                <tbody>
                    <tr>
                        <td class="text-left no-border" style="width: 20%">
                            &nbsp;
                        </td>

                        <td class="text-center no-border" style="width: 30%">
                            {{ number_format($receiptItemChunk->sum('vatable_sales'), 2) }}
                        </td>

                        <td class="text-left no-border" style="width: 25%">
                            &nbsp;
                        </td>
                        
                        <td class="text-right no-border" style="width: 10%">
                            
                        </td>

                        <td class="text-right no-border" style="width: 15%">
                            
                        </td>
                    </tr>
                    
                    <tr>
                        <td class="text-left no-border" style="width: 20%">
                            &nbsp;
                        </td>

                        <td class="text-center no-border" style="width: 30%">
                            
                        </td>

                        <td class="text-left no-border" style="width: 25%">
                            &nbsp;
                        </td>
                        
                        <td class="text-right no-border" style="width: 10%">
                            
                        </td>

                        <td class="text-right no-border" style="width: 15%">
                            
                        </td>
                    </tr>

                    <tr>
                        <td class="text-left no-border" style="width: 20%">
                            &nbsp;
                        </td>

                        <td class="text-center no-border" style="width: 30%">
                            
                        </td>

                        <td class="text-left no-border" style="width: 25%">
                            &nbsp;
                        </td>
                        
                        <td class="text-right no-border" style="width: 10%">
                            
                        </td>

                        <td class="text-right no-border" style="width: 15%">
                            
                        </td>
                    </tr>

                    <tr>
                        <td class="text-left no-border" style="width: 20%">
                            &nbsp;
                        </td>

                        <td class="text-center no-border" style="width: 30%">
                            {{ number_format($receiptItemChunk->sum('vat_amount'), 3) }}
                        </td>

                        <td class="text-left no-border" style="width: 25%">
                            &nbsp;
                        </td>
                        
                        <td class="text-right no-border" style="width: 10%">
                        
                        </td>

                        <td class="text-right no-border" style="width: 15%">
                            
                        </td>
                    </tr>

                    <tr>
                        <td class="text-left no-border" style="width: 20%">&nbsp;</td>
                        <td class="text-right no-border" style="width: 30%">&nbsp;</td>
                        <td class="text-left no-border" style="width: 25%">
                            &nbsp;
                        </td>
                        
                        <td class="text-right no-border" style="width: 10%">
                            
                        </td>

                        <td class="text-right no-border" style="width: 15%">
                            
                        </td>
                    </tr>

                    <tr>
                        <td class="text-left no-border" style="width: 20%">&nbsp; </td>
                        <td class="text-right no-border" style="width: 30%">&nbsp; </td>
                        <td class="text-left no-border" style="width: 25%">
                            &nbsp;
                        </td>
                        
                        <td class="text-right no-border" style="width: 10%">
                            
                        </td>

                        <td class="text-right no-border" style="width: 15%">
                            
                        </td>
                    </tr>

                    <tr>
                        <td class="text-left no-border" style="width: 20%">&nbsp; </td>
                        <td class="text-right no-border" style="width: 30%"> </td>
                        <td class="text-left no-border" style="width: 25%">
                            &nbsp;
                        </td>
                        <td class="text-right no-border" style="width: 10%">&nbsp;</td>

                        <td class="text-right no-border" style="width: 15%">
                            {{ number_format($receiptItemChunk->sum('total_sales'), 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endforeach
</body>

</html>
