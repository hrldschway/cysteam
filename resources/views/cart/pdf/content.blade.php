<table class="no-border">
    <tr>
        <td class="no-border text-center">
            <span id="company-name" class="bold" style="font-size: 1.85rem;">
                &nbsp;
            </span>
        </td>
    </tr>
    <tr>
        <td class="no-border text-center">
            <span>
                &nbsp;
            </span>
        </td>
    </tr>
    <tr>
        <td class="no-border text-center">
            <span class="bold">
                &nbsp;
            </span>
        </td>
    </tr>
    <tr>
        <td class="no-border text-center">
            <span class="bold">
                &nbsp;
            </span>
        </td>
    </tr>
</table>

<table class="no-border" style="margin-top: 7px;">
    <tr>
        <td class="no-border text-left" style="width: 75%;">
            <span class="bold" style="font-size: 1.3rem;">
                &nbsp;
            </span>
        </td>
        <td class="no-border input-label text-left" style="width: 6%;">
            <span class="arial">
                &nbsp;
            </span>
        </td>
        <td class="no-border input-value" style="width: 19%;">
            {{ Carbon\Carbon::parse($latestReceipt->receipt_date)->format('F j, Y') }}
        </td>
    </tr>
</table>

<table class="no-border" style="margin-top: 10px;">
    <tr>
        <td class="no-border input-label text-left" style="width: 9%;">
            &nbsp;
        </td>
        <td class="no-border input-value" style="width: 60%;">
            {{ $latestReceipt->customer }}
        </td>
        <td class="no-border input-label text-left" style="width: 4%">
            &nbsp;
        </td>
        <td class="no-border input-value" style="width: 20%;">
            {{ $latestReceipt->tin }}
        </td>
    </tr>
</table>

<table class="no-border">
    <tr>
        <td class="no-border input-label text-left" style="width: 8%">
            &nbsp;
        </td>
        <td class="no-border input-value" style="width: 90%;">
            {{ $latestReceipt->street }}
        </td>
    </tr>
</table>
<table class="no-border">
    <tr>
        <td class="no-border input-label text-left" style="width: 10%">
            &nbsp;
        </td>
        <td class="no-border input-value" style="width: 44%;">
        </td>
        <td class="no-border input-label text-center" style="width: 3%;">
            &nbsp;
        </td>
        <td class="no-border" style="width: 20%;">
            {{ $latestReceipt->payment_terms }}
        </td>
        <td class="no-border input-label text-center" style="width: 3%">
            &nbsp;
        </td>
        <td class="no-border input-value" style="width: 17%;">
            &nbsp;
        </td>
    </tr>
</table>

<table class="no-border">
    <tr>
        <td class="no-border input-label text-left" style="width: 13%;">
            &nbsp;
        </td>
        <td class="no-border" style="width: 20%;">
        </td>
        <td class="no-border input-label text-center" style="width: 15%">
            &nbsp;
        </td>
        <td class="no-border" style="width: 20%;">
        </td>
    </tr>
</table>

<table class="no-border" style="margin-top: 4px;">
    <thead>
        <tr>
            <th class="item-header text-center no-border">
                &nbsp;
            </th>
            <th class="item-header text-center no-border">
                &nbsp;
            </th>
            <th class="item-header text-center no-border">
                &nbsp;
            </th>
            <th class="item-header text-center no-border">
                &nbsp;
            </th>
            <th class="item-header text-center no-border">
                &nbsp;
            </th>
            <th class="item-header text-center no-border">
                &nbsp;
            </th>
        </tr>
    </thead>
    <tbody>
        @foreach ($receiptItems as $receiptItem)
            @for ($i = 0; $i < $receiptItem->name_divisible_count; $i++)
                @if ($i === 0)
                    <tr>
                        <td class="text-center item-value no-border" style="width: 7%">
                            {{ number_format($receiptItem->quantity, 2) }}
                        </td>
                        <td class="text-center item-value no-border" style="width: 7%">
                            {{ $receiptItem->unit_of_measurement }}
                        </td>
                        <td class="text-center item-value no-border" style="width: 47%">
                            {{ Str::substr($receiptItem->name, $i * 60, 60) }}
                        </td>
                        <td class="text-right item-value no-border" style="width: 12.5%">
                            {{ number_format(applyTax($receiptItem->price, true) * $receiptItem->size_quantity ?? 0, 2) }}
                        </td>
                        <td class="text-right item-value no-border" style="width: 12.5%; font-size: 10px">
                            @if ($receiptItem->item_discount > 0 && $receiptItem->is_item_discount_percentage)
                                @if ($receiptItem->item_discount - floor($receiptItem->item_discount) > 0)
                                    {{ number_format($receiptItem->item_discount ?? 0, 2) }}%/
                                @else
                                    {{ number_format($receiptItem->item_discount ?? 0, 0) }}%/
                                @endif
                            @endif
                            {{ number_format($receiptItem->discount ?? 0, 2) }}
                        </td>
                        <td class="text-right item-value no-border" style="width: 12.5%">
                            {{ number_format($receiptItem->total_amount ?? 0, 2) }}
                        </td>
                    </tr>
                @else
                    <tr>
                        <td class="text-center item-value no-border" style="width: 7%">
                            &nbsp;
                        </td>
                        <td class="text-center item-value no-border" style="width: 7%">
                            &nbsp;
                        </td>
                        <td class="text-center item-value no-border" style="width: 47%">
                            {{ Str::substr($receiptItem->name, $i * 60, 60) }}
                        </td>
                        <td class="text-right item-value no-border" style="width: 12.5%">
                            &nbsp;
                        </td>
                        <td class="text-right item-value no-border" style="width: 12.5%">
                            &nbsp;
                        </td>
                        <td class="text-right item-value no-border" style="width: 12.5%">
                            &nbsp;
                        </td>
                    </tr>
                @endif
            @endfor
        @endforeach

        @for ($i = 0; $i < $fillableRowCount; $i++)
            <tr>
                <td class="text-center item-value no-border" style="width: 7%">
                    &nbsp;
                </td>
                <td class="text-center item-value no-border" style="width: 7%">
                    &nbsp;
                </td>
                <td class="text-center item-value no-border" style="width: 47%">
                    &nbsp;
                </td>
                <td class="text-right item-value no-border" style="width: 12.5%">
                    &nbsp;
                </td>
                <td class="text-right item-value no-border" style="width: 12.5%">
                    &nbsp;
                </td>
                <td class="text-right item-value no-border" style="width: 12.5%">
                    &nbsp;
                </td>
            </tr>
        @endfor

        <tr>
            <td class="text-center item-value no-border" style="width: 14%" colspan="2">
                &nbsp;
            </td>
            <td class="text-center item-value no-border" style="width: 61%" colspan="2">
                &nbsp;
            </td>
            <td class="text-right item-value no-border" style="width: 12.5%">
                &nbsp;
            </td>
            <td class="text-right item-value no-border" style="width: 12.5%">
                &nbsp;
            </td>
        </tr>
    </tbody>
</table>

@if ($printTotal)
    <table class="no-border">
        <tr>
            <td class="text-left no-border" style="width: 14%">
                &nbsp;
            </td>
            <td class="text-right item-value no-border" style="width: 29.5%">
                &nbsp;
            </td>
            <td class="no-border" style="width: 30%">
                <span style="margin-left: 10px;">
                    &nbsp;
                </span>
            </td>
            <td class="text-right item-value no-border" style="width: 14%">
                &nbsp;
            </td>
            <td class="text-right item-value no-border" style="width: 12.5%">
                {{ number_format($totalSales ?? 0, 2) }}
            </td>
        </tr>

        <tr>
            <td class="text-left no-border" style="width: 14%">
                &nbsp;
            </td>
            <td class="text-right item-value bold no-border" style="width: 29.5%">
                &nbsp;
            </td>
            <td class="no-border" style="width: 30%">
                <span style="margin-left: 10px;">
                    &nbsp;
                </span>
            </td>
            <td class="text-right item-value no-border" style="width: 14%">
                &nbsp;
            </td>
            <td class="text-right item-value no-border" style="width: 12.5%">
                {{ number_format($cart->vat_amount ?? 0, 2) }}
            </td>
        </tr>

        <tr>
            <td class="text-left no-border" style="width: 14%">
                &nbsp;
            </td>
            <td class="text-right item-value bold no-border" style="width: 29.5%">
                &nbsp;
            </td>
            <td class="no-border" style="width: 30%">
                <span style="margin-left: 10px;">
                    &nbsp;
                </span>
            </td>
            <td class="text-right item-value no-border" style="width: 14%">
                &nbsp;
            </td>
            <td class="text-right item-value no-border" style="width: 12.5%">
                {{ number_format($cart->vatable_sales ?? 0, 2) }}
            </td>
        </tr>

        <tr>
            <td class="text-left no-border" style="width: 43.5%" colspan="2">
                &nbsp;
            </td>
            <td class="no-border" style="width: 30%">
                <span style="margin-left: 115px; font-size: 11px">
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/ Other Discount
                </span>
            </td>
            <td class="text-right item-value no-border" style="width: 14%">
                &nbsp;
            </td>
            <td class="text-right item-value no-border" style="width: 12.5%">
                {{ number_format($cart->total_item_discount + $cart->discount ?? 0, 2) }}
            </td>
        </tr>

        <tr>
            <td class="text-left no-border" style="width: 43.5%" colspan="2">
                &nbsp;
            </td>
            <td class="no-border" style="width: 30%">
                <span style="margin-left: 10px;">
                    &nbsp;
                </span>
            </td>
            <td class="text-right item-value no-border" style="width: 14%;">
                &nbsp;
            </td>
            <td class="text-right item-value no-border" style="width: 12.5%">
                {{ number_format($cart->total_sales ?? 0, 2) }}
            </td>
        </tr>

        <tr>
            <td class="text-left no-border" style="width: 43.5%" colspan="2">
                &nbsp;
            </td>
            <td class="no-border" style="width: 30%">
                <span style="margin-left: 10px;">
                    &nbsp;
                </span>
            </td>
            <td class="text-right item-value no-border" style="width: 14%">
                &nbsp;
            </td>
            <td class="text-right item-value no-border" style="width: 12.5%">
                {{ number_format($cart->vat_amount ?? 0, 2) }}
            </td>
        </tr>

        <tr>
            <td class="text-left no-border" style="width: 43.5%" colspan="2">
                &nbsp;
            </td>
            <td class="no-border" style="width: 30%">
                <span style="margin-left: 10px;">
                    &nbsp;
                </span>
            </td>
            <td class="text-right item-value no-border" style="width: 14%">
                &nbsp;
            </td>
            <td class="text-right item-value bold no-border" style="width: 12.5%">
                {{ number_format($cart->total_sales ?? 0, 2) }}
            </td>
        </tr>
    </table>
@endif
