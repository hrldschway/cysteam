@extends('layouts.admin')

@section('title', 'Show Package')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('packages.index') }}" class="text-muted">Packages</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Package Details</a>
    </li>
@endsection

@section('content')<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Package Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('packages.edit', $package->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i> 
            </a> 

            <form class="d-inline" action="{{ route('packages.destroy', $package->id)}}" method="post">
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
                                    <span class="text-muted">Type:</span>
                                </td>
                                <td>
                                    {{ $package->type }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Quantity:</span>
                                </td>
                                <td>
                                    {{ $package->quantity }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Measurement:</span>
                                </td>
                                <td>
                                    {{ $package->measurement }} 
                                </td>
                            </tr>   

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Description:</span>
                                </td>
                                <td>
                                    {{ $package->description }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Remarks:</span>
                                </td>
                                <td>
                                    {{ $package->remarks }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Transaction Number:</span>
                                </td>
                                <td>
                                    {{ $package->waybill->transaction_number }} 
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
