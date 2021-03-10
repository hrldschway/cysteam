@extends('layouts.admin')

@section('title', 'Show Inventory Adjustment')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryAdjustments.index') }}" class="text-muted">Inventory Adjustments</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Inventory Adjustments Details</a>
    </li>
@endsection

@section('content')<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Inventory Adjustment Details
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
                                    <span class="text-muted">Item</span>
                                </td>
                                <td>
                                    <a href="{{ route('items.show', $inventoryAdjustment->item->id) }}">{{ $inventoryAdjustment->item->name }}</a> 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Date</span>
                                </td>
                                <td>
                                    {{ $inventoryAdjustment->date }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Quantity</span>
                                </td>
                                <td>
                                    {{ $inventoryAdjustment->quantity }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Adjustment Type</span>
                                </td>
                                <td>
                                    {{ $inventoryAdjustment->adjustment_type }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Transaction Type</span>
                                </td>
                                <td>
                                    {{ $inventoryAdjustment->transaction_type }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Reason</span>
                                </td>
                                <td>
                                    {{ $inventoryAdjustment->reason }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Employee</span>
                                </td>
                                <td>
                                    {{ $inventoryAdjustment->user->name }} 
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
