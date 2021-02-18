@extends('layouts.admin')

@section('title', 'Show Expired Inventory')

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Expired Inventory Details
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Item Name:</span>
                                </td>
                                <td>
                                    @if($expiredInventory->item)
                                        <a href="{{ route('items.show', $expiredInventory->item->id) }}">{{ $expiredInventory->item->name }}</a>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> User:</span>
                                </td>
                                <td>
                                    @if($expiredInventory->user)
                                        <a href="{{ route('users.show', $expiredInventory->user->id) }}">{{ $expiredInventory->user->name }}</a>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Purchase Price:</span>
                                </td>
                                <td>
                                    @money($expiredInventory->purchase_price ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Quantity:</span>
                                </td>
                                <td>
                                    {{ $expiredInventory->quantity }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Warehouse:</span>
                                </td>
                                <td>
                                    @if ($expiredInventory->warehouse)
                                        <a href="{{ route('warehouses.show', $expiredInventory->warehouse->id) }}">{{ $expiredInventory->warehouse->name }}</a>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Purchase Date:</span>
                                </td>
                                <td>
                                    {{ date('F j, Y', strtotime($expiredInventory->purchase_date)) }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> State:</span>
                                </td>
                                <td>
                                    {{ $expiredInventory->state }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Lot Number:</span>
                                </td>
                                <td>
                                    {{ $expiredInventory->lot_number }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Expiration Date:</span>
                                </td>
                                <td>
                                    {{ date('F j, Y', strtotime($expiredInventory->expiration_date)) }}
                                </td>
                            </tr>

                        </tbody>

                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

@endsection
