@extends('layouts.admin')

@section('title', 'Show Supplier Discount')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('supplierDiscounts.index', [$supplier->id, $supplierDiscount->id]) }}" class="text-primary">Supplier Discount</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Supplier Discount Details</a>
    </li>
@endsection

@section('content')<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Supplier Discount Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('supplierDiscounts.edit', [$supplier->id, $supplierDiscount->id]) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i> 
            </a> 

            <form class="d-inline" action="{{ route('supplierDiscounts.destroy', [$supplier->id, $supplierDiscount->id])}}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger font-weight-bolder m-2"
                    type="submit">
                    <i class="icon-xl la la-trash"></i>
                </button>
            </form>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer d-flex flex-col">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Discount:</span>
                                </td>
                                <td>
                                    {{ $supplierDiscount->discount }} 
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Percentage</span>
                                </td>
                                <td>
                                    @if ($supplierDiscount->is_percentage == 1)
                                    <i class="fa fa-check text-success"></i>
                                    @else
                                    <span class="text-danger" style="font-weight: 600; font-size: 1.7rem">x</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Description:</span>
                                </td>
                                <td>
                                    {{ $supplierDiscount->description }} 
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