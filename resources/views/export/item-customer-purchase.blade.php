<table>
    <thead>
        <tr>
            <th>Item</th>
            <th>Quantity Purchased</th>
            <th>Total Amount</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>
                {{ object_get($item, 'name', null) }}
                @if (request()->start && request()->end)
                    ({{ Carbon\Carbon::createFromFormat('Y-m-d', request()->start)->format('F j, Y') }}
                    - {{ Carbon\Carbon::createFromFormat('Y-m-d', request()->end)->format('F j, Y') }})
                @else
                    ({{ Carbon\Carbon::today()->format('F j, Y') }})
                @endif
            </td>
            <td>
                &nbsp;
            </td>
        </tr>

        @foreach ($customers as $customer)
            <tr>
                <td>
                    {{ object_get($customer, 'name', null) }}
                </td>
                <td>
                    {{ $customer->cartItems->sum('quantity') }}
                </td>
                <td>
                    {{ $customer->cartItems->sum('total_amount') }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
