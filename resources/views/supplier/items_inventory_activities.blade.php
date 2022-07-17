@extends('layouts.admin')

@section('title', 'Supplier Items Inventory Activities')

@section('showDateFilterNoTime', true)

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.show', $supplier->id) }}" class="text-primary">Supplier Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Item Inventory Activities</a>
    </li>
@endsection

@section('content')

<div class="card w-100 min-h-100">
    <div class="card-body w-100">
        <div class="w-100 dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="w-100 table-responsive no-scrollbar">
                <table id="itemInventoryActivities" class="table table-separate table-head-custom table-checkable dataTable no-footer no-scroll">
                    <thead>
                        <tr>
                            <th class="text-nowrap cursor-pointer">Item</th>
                            <th class="text-nowrap cursor-pointer">Cost</th>
                            <th class="text-nowrap cursor-pointer">Price</th>
                            <th class="text-nowrap cursor-pointer">Reorder</th>
                            <th class="text-nowrap cursor-pointer">Stocks</th>
                            <th class="text-nowrap cursor-pointer">Sold</th>
                            <th class="text-nowrap cursor-pointer">NotServed</th>
                            <th class="text-nowrap cursor-pointer" title="Sold last 1 week">SoldLast 1w</th>
                            <th class="text-nowrap cursor-pointer" title="Sold last 2 weeks">SoldLast 2w</th>
                            <th class="text-nowrap cursor-pointer" title="Sold last 3 weeks">SoldLast 3w</th>
                            <th class="text-nowrap cursor-pointer" title="Sold last 4 weeks">SoldLast 4w</th>
                            <th class="text-nowrap cursor-pointer">BadOrders</th>
                            <th class="text-nowrap cursor-pointer">Expired</th>
                            <th class="text-nowrap cursor-pointer">Adjustments</th>
                            <th class="text-nowrap cursor-pointer">ActualCount</th>
                            <th class="text-nowrap cursor-pointer">Floating</th>
                            <th class="text-nowrap cursor-pointer">LastPurchase</th>
                            <th class="text-nowrap cursor-pointer">LastPurchase(2)</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')

<link rel="stylesheet" href="{{ asset('css/datatable/button.css') }}">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/select/1.4.0/js/dataTables.select.min.js"></script>
<script src="https://cdn.datatables.net/searchbuilder/1.3.4/js/dataTables.searchBuilder.min.js"></script>
    <script>
        $(document).ready(function () {
            getItemInventoryActivities({{ $supplier->id }}, "{{ request()->input('start') }}", "{{ request()->input('end') }}");
        });

        function getItemInventoryActivities(supplierId, startAt, endAt) {
            $('#itemInventoryActivities').DataTable({
                "iDisplayLength": 30,
                dom: 'BQlfrtip',
                buttons: [
                    'copy', 'csv', 'excel',{
                        extend: 'pdfHtml5',
                        orientation: 'landscape',
                        pageSize: 'LEGAL'
                    }
                ],
                select: true,
                scrollX: true,
                ajax: '/suppliers/'+supplierId+'/items-inventory-activities-data?startAt='+startAt+'&endAt='+endAt,
                columns: [
                {
                    data: 'name',
                },
                {
                    data: 'cost',
                },
                {
                    data: 'price',
                },
                {
                    data: 'reorder_point',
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
                    render: function (data, type) {
                        let lastPurchase = data;

                        if (data) {
                            lastPurchase = data.split('|')[0];
                        }

                        return data;
                    }
                },
                {
                    data: 'second_to_last_purchase',
                }
            ],
            });
        }
    </script>
@endpush