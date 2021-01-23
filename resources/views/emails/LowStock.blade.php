<p>Hi {{ env('COMPANY') }}, this is your low stock monitoring email</p>

<style>
    table.GeneratedTable {
        width: 100%;
        background-color: #ffffff;
        border-collapse: collapse;
        border-width: 2px;
        border-color: #009dff;
        border-style: solid;
        color: #292929;
    }

    table.GeneratedTable td,
    table.GeneratedTable th {
        border-width: 2px;
        border-color: #009dff;
        border-style: solid;
        padding: 3px;
    }

    table.GeneratedTable thead {
        background-color: #009dff;
    }

</style>

<table class="GeneratedTable">
    <thead>
        <tr>
            <th>Medicine</th>
            <th>Reorder Point</th>
            <th>Quantity</th>
        </tr>
    </thead>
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
</table>
