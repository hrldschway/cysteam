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
        @else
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
        @foreach($cart->cartItems as $cartItem)
            @foreach($cartItem->sizes as $size)
                <tr>
                    <td>
                        {{ object_get($cartItem->item, 'item_code', null) }}
                    </td>
                    <td>
                        <span>{{ object_get($cartItem->item, 'name', null) }}</span>
                        @foreach($cartItem->inventories as $inventory)
                            @foreach($inventory->lots as $lot)
                                <span>({{ object_get($lot, 'lot_number', null) }})</span>
                            @endforeach
                        @endforeach
                    </td>
                    <td>
                        {{ $size->unit_of_measurement }}
                    </td>
                    <td>
                        {{ object_get($size->pivot, 'total', 1) }}
                    </td>
                    <td>
                        @money($cartItem->price_with_tax ?? 0 , 'PHP')
                    </td>
                    <td>
                        {{ $cartItem->discount_rate }}%
                    </td>
                    <td>
                        @money($size->total_quantity * $cartItem->unit_price_with_discount ?? 0, 'PHP')
                    </td>
                </tr>
            @endforeach

            @if($cartItem->quantity_by_piece)
                <tr>
                    <td>{{ object_get($cartItem->item, 'item_code', null) }}</td>
                    <td>
                        <span>{{ object_get($cartItem->item, 'name', null) }}</span>
                        @foreach($cartItem->inventories as $inventory)
                            @foreach($inventory->lots as $lot)
                                <span>({{ object_get($lot, 'lot_number', null) }})</span>
                            @endforeach
                        @endforeach
                    </td>
                    <td>
                        PC
                    </td>
                    <td>
                        {{ $cartItem->quantity_by_piece ?? 0 }}
                    </td>
                    <td>
                        @money($cartItem->price_with_tax ?? 0, 'PHP')
                    </td>
                    <td>
                        {{ $cartItem->discount_rate }}%
                    </td>
                    <td>
                        @money($cartItem->quantity_by_piece 
                            * $cartItem->unit_price_with_discount 
                            ?? 0, 'PHP')
                    </td>
                </tr>
            @endif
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
                @money($cart->gross_amount ?? 0, 'PHP')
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
                @money($cart->total_discount ?? 0, 'PHP')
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
                @money($cart->gross_amount - ($cart->total_discount) ?? 0, 'PHP')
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
                @money(object_get($cart, 'vatable_sales', 0), 'PHP')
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
                @money($cart->vat_amount ?? 0, 'PHP')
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
                @money(object_get($cart, 'total_sales', 0), 'PHP')
            </td>
        </tr>
    </tbody>
</table>