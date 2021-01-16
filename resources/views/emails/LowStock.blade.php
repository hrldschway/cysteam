<p>Low stock monitoring</p>

<table>
    <tr>
        <th>Medicine</th>
        <th>Reorder Point</th>
        <th>Quantity</th>
    </tr>
</table>
<tbody>
    @foreach ($medicines as $medicine)
        @if ($medicine->inventories->sum('quantity') <= $medicine->reorder_point)
            <tr>
                <td> {{ $medicine->name }}</td>
                <td> {{ $medicine->reorder_point }}</td>
                <td> {{ $medicine->inventories->sum('quantity') }}</td>
            </tr>
        @endif
    @endforeach
</tbody>