@extends('layouts.admin')

@section('title', 'Show Vendor')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('vendors.index') }}" class="text-primary">Vendors</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Vendor Details</a>
    </li>
@endsection

@section('content')<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Vendor Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('vendors.edit', $vendor->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i> 
            </a> 

            <form class="d-inline" action="{{ route('vendors.destroy', $vendor->id)}}" method="post">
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
                                    <span class="text-muted">Vendor Name</span>
                                </td>
                                <td>
                                    {{ $vendor->name }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">TIN</span>
                                </td>
                                <td>
                                    {{ $vendor->tin }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Address</span>
                                </td>
                                <td>
                                    {{ $vendor->address }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Contact Number</span>
                                </td>
                                <td>
                                    {{ $vendor->contact_number }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">ATC</span>
                                </td>
                                <td>
                                    @if ($vendor->is_atc == 1)
                                        Yes
                                    @else
                                        No
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Withholding Tax</span>
                                </td>
                                <td>
                                    {{ $vendor->withholding_tax }} 
                                </td>
                            </tr>
                            
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">VAT Type</span>
                                </td>
                                <td>
                                    {{ $vendor->vat_type }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Contact Person</span>
                                </td>
                                <td>
                                    {{ $vendor->contact_person }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Contact Person Number</span>
                                </td>
                                <td>
                                    {{ $vendor->contact_person_number }} 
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
