@extends('layouts.admin')

@section('title', 'Show Supplier')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.show', $supplier->id) }}" class="text-primary">Supplier Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Supplier Item Details</a>
    </li>
@endsection

@section('content')
<div class="row mb-10">
    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Supplier Item Details
                    </h3>
                </div>
                <div class="card-toolbar">
                    <!--begin::Button-->
                    <a href="{{ route('supplierItems.edit', [$supplier->id, $supplierItem->id]) }}" class="btn btn-primary font-weight-bolder m-2">
                        <i class="icon-xl la la-pencil" text-success mr-5></i>
                    </a>

                    <form class="d-inline" action="{{ route('supplierItems.destroy', [$supplier->id, $supplierItem->id])}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger font-weight-bolder m-2" type="submit">
                            <i class="icon-xl la la-trash"></i>
                        </button>
                    </form>
                    <!--end::Button-->
                </div>
            </div>
            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <!--begin: Datatable-->
                            <table
                                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <tbody>
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Name</span>
                                        </td>
                                        <td>
                                            {{ $supplierItem->item->name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Price</span>
                                        </td>
                                        <td>
                                            {{ $supplierItem->price }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Discount Rate</span>
                                        </td>
                                        <td>
                                            {{ $supplierItem->discount_rate }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Remarks</span>
                                        </td>
                                        <td>
                                            {{ $supplierItem->remarks}}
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
    </div>

    <div class="col-md-4">
        <div class="card card-custom ">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Purchase Discounts
                    </h3>
                </div>
                <div class="card-toolbar">
                    <!--begin::Button-->
                    <a href="{{ route('supplierItemDiscounts.index', [$supplier->id, $supplierItem->id]) }}" class="btn btn-sm btn-primary font-weight-bolder">
                        Manage Discount
                    </a> 
                </div>
            </div>
            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <!--begin: Datatable-->
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <thead>
                                    <th class="text-left">Discount</th>
                                    <th class="text-right">Description</th>
                                    <th class="text-center">Percentage</th>
                                </thead>
                                <tbody>
                                    @foreach ( $supplierItem->supplierItemDiscounts as $supplierItemDiscount)
                                        <tr>
                                            <td class="text-left">
                                                {{ $supplierItemDiscount->discount }}
                                                @if ($supplierItemDiscount->is_percentage == 1)
                                                    %
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                {{ $supplierItemDiscount->description }}
                                            </td>
                                            <td class="text-center">
                                                @if ($supplierItemDiscount->is_percentage == 1)
                                                    <i class="fa fa-check text-success"></i>
                                                @else
                                                    <span class="text-danger" style="font-weight: 600; font-size: 1.7rem">x</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    
                                </tbody>
                            </table>
                            <!--end: Datatable-->
                            @if(method_exists($supplierItemDiscounts, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $supplierItemDiscounts->links() }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if ($supplierItemHistories->isNotEmpty())
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Histories
                </h3>
            </div>
        </div>

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Item</th>
                                    <th>Price</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($supplierItemHistories as $supplierItemHistory)
                                    <tr>
                                        <td>{{ date_format($supplierItemHistory->created_at, 'F j, Y H:i:s A') }}</td>
                                        <td>{{ $supplierItemHistory->supplierItem->item->name }}</td>
                                        <td>{{ $supplierItemHistory->price }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if(method_exists($supplierItemHistory, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $supplierItemHistory->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection