@extends('layouts.admin')

@section('title', 'Show Waybill')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('waybills.index') }}" class="text-primary">Waybills</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Waybill Details</a>
    </li>
@endsection

@section('content')

<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Waybill Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('waybills.edit', $waybill->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i> 
            </a> 

            <form class="d-inline" action="{{ route('waybills.destroy', $waybill->id)}}" method="post">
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
                                    <span class="text-muted"> Transaction Number: </span>
                                </td>
                                <td>
                                    {{ $waybill->transaction_number }} 
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Voyage Number: </span>
                                </td>
                                <td>
                                    {{ $waybill->voy_no }} 
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Carrier: </span>
                                </td>
                                <td>
                                    {{ $waybill->carrier }} 
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Shipper: </span>
                                </td>
                                <td>
                                    {{ $waybill->shipper }} 
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Consignee: </span>
                                </td>
                                <td>
                                    {{ $waybill->consignee }} 
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Mode of Payment: </span>
                                </td>
                                <td>
                                    {{ $waybill->mode_of_payment }} 
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Shipped Date: </span>
                                </td>
                                <td>
                                    {{ $waybill->shipped_date }} 
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Received Date: </span>
                                </td>
                                <td>
                                    {{ $waybill->received_date }} 
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Documents: </span>
                                </td>
                                <td>
                                    <a href="{{ route('medias.show', ['waybills', $waybill->id]) }}" class="btn-link"> View Supporting Documents </a>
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

{{-- Packages Items table --}}
<x-items-table 
    :items="$packages" 
    :modelName="'Package'" 
    :columns="['type', 'quantity', 'measurement', 'description', 'remarks']"
    :actionLinks="['show', 'edit', 'destroy']"
/>
{{-- Packages Items table --}}

@endsection
