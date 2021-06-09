@extends('layouts.admin')

@section('title', 'Receipt Entries')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('receiptEntries.index') }}" class="text-primary">Receipt Entries</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Supplier Purchase Orders</a>
    </li>
@endsection

@section('content')
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Supplier Purchase Orders
            </h3>
        </div>
    </div>
    <div class="card-body">
        @if ($purchaseOrders->isNotEmpty())
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control" name="searchPurchaseOrder" value="{{ request()->get('searchPurchaseOrder') }}" placeholder="Search for..."/>

                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($purchaseOrders->isNotEmpty())
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>PO Number</th>
                                    <th>PO Name</th>
                                    <th>Item Count</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($purchaseOrders as $purchaseOrder)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">{{ strToUpper(substr($purchaseOrder->purchase_order_no, -3)) }}</div>
                                                </div>
                                                <div class="ml-3">
                                                    <a href="{{ route('purchaseOrders.show', $purchaseOrder->id) }}"
                                                        class="line-height-sm d-block pb-2">
                                                        {{ $purchaseOrder->purchase_order_no }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $purchaseOrder->name }}
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $purchaseOrder->purchaseOrderItems->count() }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-left">
                                            <span class="font-weight-bolder label label-sm label-light-danger 
                                                label-inline p-2 min-w-45px">
                                                In-progress
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('receiptEntries.receiptEntry', [$purchaseOrder->id]) }}" class="btn btn-sm btn-clean" data-toggle="tooltip" title="Add Receipt Entry"> 
                                                <i class="la la-plus-circle"></i> Receipt entry
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $purchaseOrders->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
