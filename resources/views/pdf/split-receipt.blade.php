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
            padding: 3.7px;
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
            margin-top: 70px;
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

        .mt-items {
            margin-top: 40px;
        }
    </style>
</head>

<body>
    @foreach ($receiptItems->chunk(object_get($splitReceiptPerPage, 'content', 5)) as $receiptItemChunk)
        <div class="text-right mt-20" style="margin-bottom: -10px;">
            <span class="d-block text-lg">
                {{ Carbon\Carbon::parse($receipt->receipt_date)->format('F j, Y') }}
            </span>
        </div>
        
        <table class="no-border">
            <tbody>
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
                            &nbsp;
                        </span>
                    </td>

                    <td class="no-border" style="width: 5%">&nbsp;</td>
                    <td class="text-left no-border" style="width: 20%">
                        <span class="text-md">
                            &nbsp;
                        </span>
                    </td>

                    <td class="no-border" style="width: 5%">&nbsp;</td>
                    <td class="text-left no-border" style="width: 15%">
                        <span class="text-md">
                            {{ object_get($receipt, 'po_number', null) }}
                        </span>
                    </td>
                </tr>

                <tr class="no-border">
                    <td class="no-border" style="width: 15%">&nbsp;</td>
                    <td class="text-left no-border" style="width: 57%">
                        <span class="text-md">
                            &nbsp;
                        </span>
                    </td>

                    <td class="no-border" style="width: 8%">&nbsp;</td>
                    <td colspan="3" class="text-center no-border" style="width: 20%">
                        <span class="text-md">
                            &nbsp;
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
        
        <div class="@if (!$loop->last) page-break @endif" style="margin-top: 10px;">
            <table class="no-border mt-items">
                <tbody>
                    @foreach ($receiptItemChunk as $receiptItem)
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
                                <span class="text-md">{{ $receiptItem->item_with_brand }}</span>
                                @if ($receiptItem->bookingItem)
                                    @foreach ($receiptItem->bookingItem->cartItem->inventories as $inventory)
                                        {{-- @foreach ($inventory->lots as $lot) --}}
                                            <span class="text-muted text-md">{{ $inventory->lot_number }}
                                                ({{ $inventory->expiration_at }})</span>
                                        {{-- @endforeach --}}
                                    @endforeach
                                @endif
                            </td>

                            <td class="text-right no-border" style="width: 13%">
                                <span class="text-md">
                                    {{ number_format($receiptItem->price_with_tax, 2) }}
                                </span>
                            </td>

                            <td class="text-center no-border" style="width: 10%">
                                <span class="text-md">
                                    @if ($receiptItem->is_item_discount_percentage)
                                        {{ $receiptItem->discount_display }}
                                    @else
                                        {{ number_format($receiptItem->discount_display * $receiptItem->total_quantity, 2) }}
                                    @endif
                                </span>
                            </td>

                            <td class="text-right no-border" style="width: 15%">
                                <span class="text-md">
                                    {{ number_format($receiptItem->total_quantity * $receiptItem->unit_price_with_discount, 2) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                    
                    @if ($receiptItemChunk->count() < 20)
                        @php
                            $remainingItems = 20 - ($receiptItemChunk->count() % 20);
                        @endphp

                        @for ($i = 0; $i < $remainingItems; $i++)
                            <tr class="no-border">
                                <td class="text-center no-border" style="width: 12%">
                                    <span class="text-md">
                                        &nbsp;
                                    </span>
                                </td>

                                <td class="text-center no-border" style="width: 10%">
                                    <span class="text-md">
                                        &nbsp;
                                    </span>
                                </td>

                                <td class="text-left no-border" style="width: 40%">
                                    <span class="text-md">
                                        &nbsp;
                                    </span>
                                </td>

                                <td class="text-right no-border" style="width: 13%">
                                    <span class="text-md">
                                        &nbsp;
                                    </span>
                                </td>

                                <td class="text-center no-border" style="width: 10%">
                                    <span class="text-md">
                                        &nbsp;
                                    </span>
                                </td>

                                <td class="text-right no-border" style="width: 15%">
                                    <span class="text-md">
                                        &nbsp;
                                    </span>
                                </td>
                            </tr>
                        @endfor
                    @endif
                </tbody>
            </table>
            
            <table class="no-border" style="margin-top: -2px;">
                <tbody>
                    <tr>
                        <td class="text-left no-border" style="width: 20%">
                            &nbsp;
                        </td>

                        <td class="text-center no-border" style="width: 30%">
                            <span class="text-md">
                                {{ number_format($receiptItemChunk->sum('vatable_sales'), 2) }}
                            </span>
                        </td>

                        <td class="text-left no-border" style="width: 25%">
                            &nbsp;
                        </td>
                        
                        <td class="text-right no-border" style="width: 10%">
                            <span class="text-md">
                                &nbsp;
                            </span>
                        </td>

                        <td class="text-right no-border" style="width: 15%">
                            <span class="text-md">
                                &nbsp;
                            </span>
                        </td>
                    </tr>
                    
                    <tr>
                        <td class="text-left no-border" style="width: 20%">
                            &nbsp;
                        </td>

                        <td class="text-center no-border" style="width: 30%">
                            <span class="text-md">
                                &nbsp;
                            </span>
                        </td>

                        <td class="text-left no-border" style="width: 25%">
                            &nbsp;
                        </td>
                        
                        <td class="text-right no-border" style="width: 10%">
                            <span class="text-md">
                                &nbsp;
                            </span>
                        </td>

                        <td class="text-right no-border" style="width: 15%">
                            <span class="text-md">
                                &nbsp;
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-left no-border" style="width: 20%">
                            &nbsp;
                        </td>

                        <td class="text-center no-border" style="width: 30%">
                            <span class="text-md">
                                &nbsp;
                            </span>
                        </td>

                        <td class="text-left no-border" style="width: 25%">
                            &nbsp;
                        </td>
                        
                        <td class="text-right no-border" style="width: 10%">
                            <span class="text-md">
                                &nbsp;
                            </span>
                        </td>

                        <td class="text-right no-border" style="width: 15%">
                            <span class="text-md">
                                &nbsp;
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-left no-border" style="width: 20%">
                            &nbsp;
                        </td>

                        <td class="text-center no-border" style="width: 30%">
                            <span class="text-md">
                                {{ number_format($receiptItemChunk->sum('vat_amount'), 3) }}
                            </span>
                        </td>

                        <td class="text-left no-border" style="width: 25%">
                            &nbsp;
                        </td>
                        
                        <td class="text-right no-border" style="width: 10%">
                            <span class="text-md">
                                &nbsp;
                            </span>
                        </td>

                        <td class="text-right no-border" style="width: 15%">
                            <span class="text-md">
                                &nbsp;
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-left no-border" style="width: 20%">&nbsp;</td>
                        <td class="text-right no-border" style="width: 30%">&nbsp;</td>
                        <td class="text-left no-border" style="width: 25%">&nbsp;</td>
                        
                        <td class="text-right no-border" style="width: 10%">
                            <span class="text-md">
                                &nbsp;
                            </span>
                        </td>

                        <td class="text-right no-border" style="width: 15%">
                            <span class="text-md">
                                &nbsp;
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-left no-border" style="width: 20%">&nbsp;</td>
                        <td class="text-right no-border" style="width: 30%">&nbsp;</td>
                        <td class="text-left no-border" style="width: 25%">&nbsp;</td>
                        
                        <td class="text-right no-border" style="width: 10%">
                            <span class="text-md">
                                &nbsp;
                            </span>
                        </td>

                        <td class="text-right no-border" style="width: 15%">
                            <span class="text-md">
                                &nbsp;
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-left no-border" style="width: 20%">&nbsp;</td>
                        <td class="text-right no-border" style="width: 30%">&nbsp;</td>
                        <td class="text-left no-border" style="width: 25%">&nbsp;</td>
                        <td class="text-right no-border" style="width: 10%">&nbsp;</td>

                        <td class="text-right no-border" style="width: 15%">
                            <span class="text-md">
                                {{ number_format($receiptItemChunk->sum('total_sales'), 2) }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endforeach
</body>

</html>
