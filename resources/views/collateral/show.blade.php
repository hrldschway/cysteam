@extends('layouts.admin')

@section('title', 'Show Collateral')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collaterals.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Collateral Details</a>
    </li>
@endsection

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Collateral Details
                    </h3>
                </div>
                <div class="card-toolbar">
                    <!--begin::Button-->
                    <a href="{{ route('collaterals.edit', $collateral->id) }}" class="btn btn-primary font-weight-bolder btn-sm">
                        <i class="icon-xl la la-pencil" text-success mr-5></i>
                    </a>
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
                                            <span class="text-muted"> Borrower</span>
                                        </td>
                                        <td>
                                            {{ $collateral->borrower->customer->name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Collateral Type</span>
                                        </td>
                                        <td>
                                            {{ $collateral->collateralType->name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Product Name</span>
                                        </td>
                                        <td>
                                            {{ $collateral->product_name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Value</span>
                                        </td>
                                        <td>
                                            {{ $collateral->value }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Serial Number</span>
                                        </td>
                                        <td>
                                            {{ $collateral->serial_number }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Model Name</span>
                                        </td>
                                        <td>
                                            {{ $collateral->model_name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Model Number</span>
                                        </td>
                                        <td>
                                            {{ $collateral->model_number }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Manufactured Date</span>
                                        </td>
                                        <td>
                                            {{ $collateral->manufactured_date }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Condition</span>
                                        </td>
                                        <td>
                                            {{ $collateral->condition }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Description</span>
                                        </td>
                                        <td>
                                            {{ $collateral->description }}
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
</div>
<!--end::Card-->
@endsection