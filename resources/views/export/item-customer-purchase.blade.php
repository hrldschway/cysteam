<table>
    <thead>
        <tr>
            <th>Item</th>
            <th>Quantity Purchased</th>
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
                    {{ object_get($customer, 'cart_items_sum_quantity', 0) }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
