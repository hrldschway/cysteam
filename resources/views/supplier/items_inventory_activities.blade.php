@extends('layouts.admin')

@section('title', 'Supplier Items Inventory Activities')

@section('content')



<div class="row mb-10">
    <div class="col-md-12">
        
        <table id="example" class="display compact" style="width:100%">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Stocks</th>
                    <th>Sold</th>
                    <th>Not Served</th>
                    <th>Sold last 1 week</th>
                    <th>Sold last 2 weeks</th>
                    <th>Sold last 3 weeks</th>
                    <th>Sold last 4 weeks</th>
                    <th>Bad Orders</th>
                    <th>Expired</th>
                    <th>Adjustments</th>
                    <th>Discrepancies</th>
                    <th>Floating</th>
                    <th>Last Purchase</th>
                    <th>Last Purchase(2nd)</th>
                </tr>
            </thead>
        </table>

    </div>
</div>

@endsection

@push('scripts')

<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#example').DataTable({
                "iDisplayLength": 30,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf'
                ],
                ajax: '/suppliers/{{ $supplier->id }}/items-inventory-activities-data?from=2022-07-01&to=2022-07-011',
                columns: [
                {
                    data: 'name',
                },
                {
                    data: 'stocks',
                    render: function (data, type) {
                        return data > 0 ? data : 0;
                    },
                },
                {
                    data: 'sold',
                    render: function (data, type) {
                        return data > 0 ? data : 0;
                    },
                },
                {
                    data: 'not_served',
                    render: function (data, type) {
                        return data > 0 ? data : 0;
                    },
                },
                {
                    data: 'sold_last_1_week',
                    render: function (data, type) {
                        return data > 0 ? data : 0;
                    },
                },
                {
                    data: 'sold_last_two_weeks',
                    render: function (data, type) {
                        return data > 0 ? data : 0;
                    },
                },
                {
                    data: 'sold_last_three_weeks',
                    render: function (data, type) {
                        return data > 0 ? data : 0;
                    },
                },
                {
                    data: 'sold_last_four_weeks',
                    render: function (data, type) {
                        return data > 0 ? data : 0;
                    },
                },
                {
                    data: 'bad_orders',
                    render: function (data, type) {
                        return data > 0 ? data : 0;
                    },
                },
                {
                    data: 'expired_stocks',
                    render: function (data, type) {
                        return data > 0 ? data : 0;
                    },
                },
                {
                    data: 'inventory_adjustments',
                    render: function (data, type) {
                        return data > 0 ? data : 0;
                    },
                },
                {
                    data: 'inventory_count_discrepancies',
                    render: function (data, type) {
                        return data > 0 ? data : 0;
                    },
                },
                {
                    data: 'floating_inventories',
                    render: function (data, type) {
                        return data > 0 ? data : 0;
                    },
                },
                {
                    data: 'last_purchase',
                },
                {
                    data: 'second_to_last_purchase',
                }
            ],
            });
        });
    </script>
@endpush