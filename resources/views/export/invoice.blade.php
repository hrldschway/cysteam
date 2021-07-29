<table>
    <tbody>
        <tr>
            <th>
            @if (!$cart->customer->company)
                {{ $cart->customer->personnel_name }}
            @else
                {{ $cart->customer->company }}
            @endif    
            </th>
        </tr>
        <tr>
            <th>Date</th>
            @if ($cart->receipt_date)
            <td>{{ date('F j, Y', strtotime($cart->receipt_date)) }}</td>
            @else
            <td>{{ date('F j, Y', strtotime($cart->created_at)) }}</td>
            @endif
        </tr>
        <tr>
            <th>Reference Number</th>
            <td>{{ $cart->reference_number }}</td>
        </tr>
        @if ($cart->si_number)
            <tr>
                <th>SI Number</th>
                <td>{{ $cart->si_number }}&nbsp;</td>
            </tr>
        @elseif ($cart->dr_number)
            <tr>
                <th>DR Number</th>
                <td>{{ $cart->dr_number }}&nbsp;</td>
            </tr>
        @endif
    </tbody>
</table>

<table>
    <thead>
        <tr>
            <th>Item Code</th>
            <th>Product Description</th>
            <th>UOM</th>
            <th>Quantity</th>
            <th>Unit Price</th>
            <th>Discount</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach($receipt->receiptItems as $receiptItem)
                <tr>
                    <td>
                        {{ object_get($receiptItem->item, 'item_code', null) }}
                    </td>
                    <td class="text-left d-flex flex-col text-xl py-0">
                        <span>{{ object_get($receiptItem->item, 'name', null) }}</span>
                    </td>
                    <td>
                        {{ $receiptItem->unit_of_measurement }}
                    </td>
                    <td class="text-center  text-xl py-0">
                        {{ $receiptItem->quantity }}
                    </td>
                    <td>
                        @money($receiptItem->price_with_tax ?? 0 , 'PHP')
                    </td>
                    <td>
                        @if($receiptItem->is_item_discount_percentage)
                            {{ $receiptItem->discount_display }} 
                        @else
                            @money($receiptItem->discount_display 
                                * $receiptItem->total_quantity ?? 0, 'PHP')
                        @endif
                    </td>
                    <td>
                        @money($receiptItem->total_quantity * $receiptItem->unit_price_with_discount ?? 0, 'PHP')
                    </td>
                </tr>
        @endforeach
    </tbody>
</table>

<table>
    <tbody>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>SI SUMMARY</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>Gross Amount</td>
            <td>
                {{-- @money($cart->gross_amount ?? 0, 'PHP') --}}
                @money($receipt->gross_amount ?? 0, 'PHP')
            </td>
        </tr>
        
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>Less Discount</td>
            <td>
                {{-- @money($cart->total_discount ?? 0, 'PHP') --}}
                @money($receipt->total_item_discount ?? 0, 'PHP')
            </td>
        </tr>

        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>Net Sales</td>
            <td>
                {{-- @money($cart->gross_amount - ($cart->total_discount) ?? 0, 'PHP') --}}
                @money($receipt->gross_amount - ($receipt->total_discount) ?? 0, 'PHP')
            </td>
        </tr>
        
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>VAT Sale</td>
            <td>
                {{-- @money(object_get($cart, 'vatable_sales', 0), 'PHP') --}}
                @money(object_get($receipt, 'vatable_sales', 0), 'PHP')
            </td>
        </tr>

        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>VAT Exempt Sale</td>
            <td></td>
        </tr>
        
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>Zero-Rated Sale</td>
            <td></td>
        </tr>

        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>VAT Amount</td>
            <td>
                {{-- @money($cart->vat_amount ?? 0, 'PHP') --}}
                @money($receipt->vat_amount ?? 0, 'PHP')
            </td>
        </tr>
        
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>Total Amount</td>
            <td>
                {{-- @money(object_get($cart, 'total_sales', 0), 'PHP') --}}
                @money(object_get($receipt, 'total_sales', 0), 'PHP')
            </td>
        </tr>
    </tbody>
</table>