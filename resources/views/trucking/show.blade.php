@extends('layouts.admin')

@section('title', 'Show Trucking')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.index') }}" class="text-muted">Truckings</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Trucking Details</a>
    </li>
@endsection

@section('content')
    <!--begin::Card-->
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Trucking Details
                </h3>
            </div>
            <div class="card-toolbar">
                <!--begin::Button-->
                <a href="{{ route('truckings.edit', $trucking->id) }}" class="btn btn-primary font-weight-bolder m-2">
                    <i class="icon-xl la la-pencil" text-success mr-5></i> 
                </a> 

                <form class="d-inline" action="{{ route('truckings.destroy', $trucking->id)}}" method="post">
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
                                        <span class="text-muted">Name</span>
                                    </td>
                                    <td>
                                        {{ $trucking->name }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Details</span>
                                    </td>
                                    <td>
                                        {{ $trucking->details }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Start Date</span>
                                    </td>
                                    <td>
                                        {{ Carbon\Carbon::parse($trucking->start_at)->format('F j, Y') }} 
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">End Date</span>
                                    </td>
                                    <td>
                                        {{ Carbon\Carbon::parse($trucking->end_at)->format('F j, Y') }} 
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
<!--end::Card-->

<div class="row">
    <div class="col-md-12">
        @include('trucking.trucking_item')
    </div>
    <div class="col-md-12">
        @include('trucking.agent')
    </div>
</div>

@endsection
