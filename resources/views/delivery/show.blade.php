@extends('layouts.admin')

@section('title', 'Show Delivery')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('deliveries.index') }}" class="text-primary">Deliveries</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Delivery Details</a>
    </li>
@endsection

@section('content')<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Delivery Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('deliveries.edit', $delivery->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i> 
            </a> 

            <form class="d-inline" action="{{ route('deliveries.destroy', $delivery->id)}}" method="post">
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
                                    <span class="text-muted">Customer</span>
                                </td>
                                <td>
                                    @if($delivery->customer)
                                        <a href="{{ route('customers.show', $delivery->customer->id) }}">{{ $delivery->customer->company }} - ({{ $delivery->customer->personnel_name }})</a>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Deliverer</span>
                                </td>
                                <td>
                                    @if($delivery->deliverer)
                                        <a href="{{ route('users.show', $delivery->deliverer->id) }}">{{ $delivery->deliverer->name }}</a>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Delivery Date</span>
                                </td>
                                <td>
                                    {{ Carbon\Carbon::parse($delivery->delivered_at)->format('F j, Y') }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Amount</span>
                                </td>
                                <td>
                                    @money($delivery->amount ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Contact No.</span>
                                </td>
                                <td>
                                    {{ $delivery->contact_number }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Address</span>
                                </td>
                                <td>
                                    {{ $delivery->address }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Remarks</span>
                                </td>
                                <td>
                                    {{ $delivery->remarks }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Delivered</span>
                                </td>
                                <td>
                                    @if($delivery->is_delivered)
                                        <i class="la la-check text-success"></i>
                                    @else
                                        <i class="la la-remove text-danger"></i>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Map Sketch Images: </span>
                                </td>
                                <td>
                                    <a href="{{ route('medias.show', ['deliveries', $delivery->id]) }}" class="btn-link"> View Images </a>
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

@include('delivery.related.carts')

@endsection
