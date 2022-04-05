@extends('layouts.admin')

@section('title', 'Show Purchase Planning')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchasePlannings.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Purchase Planning Details</a>
    </li>
@endsection

@section('content')
<!--begin::Customer Customer Category-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Planning Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <form class="d-inline" action="{{ route('purchasePlannings.destroy', $purchasePlanning->id)}}" method="post">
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
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">From Date:</span>
                                </td>
                                <td>
                                    {{ Carbon\Carbon::parse($purchasePlanning->from_at)->format('F j, Y') }}
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">To Date:</span>
                                </td>
                                <td>
                                    {{ Carbon\Carbon::parse($purchasePlanning->to_at)->format('F j, Y') }}
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Description:</span>
                                </td>
                                <td>
                                    {{ $purchasePlanning->description }}
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Total Amount:</span>
                                </td>
                                <td>
                                    @money($purchasePlanning->purchaseRequests->sum('total_amount') ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Total Amount:</span>
                                </td>
                                <td>
                                    @money($purchasePlanning->total_amount ?? 0, 'PHP')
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
<!--end::Customer Category-->
<div class="col-lg-12">
    @include('purchase_planning.purchase_request')
</div>
@endsection
