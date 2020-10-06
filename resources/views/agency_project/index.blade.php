@extends('layouts.admin')

@section('title', 'Create Agency Project')

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
            Agency Project
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('agency_projects.create') }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i> New Record
            </a>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <form action="{{ route('agency_projects.index') }}" method="GET">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" placeholder="Search for..."/>
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="button">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Agency</th>
                                <th>Name</th>
                                <th>Contact Person</th>
                                <th>Contact Number</th>
                                <th>Estimated Budget</th>
                                <th>Mode of Payment</th>
                                <th>Project State</th>
                                <th>Due Date</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($agencyProjects as $agencyProject)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">{{ strToUpper(substr($agencyProject->agency->name, 0, 3)) }}</div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                    {{ $agencyProject->agency->name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $agencyProject->name }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $agencyProject->contact_person }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $agencyProject->contact_number }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $agencyProject->estimated_budget }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $agencyProject->mode_of_payment }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $agencyProject->state }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $agencyProject->due_date }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('agency_projects.show', $agencyProject->id) }}" class="btn btn-sm btn-clean btn-icon"> 
                                            <i class="la la-eye"></i>
                                        </a>
                                        <a href="{{ route('agency_projects.edit', $agencyProject->id) }}" class="btn btn-sm btn-clean btn-icon" title="Edit details"> 
                                            <i class="la la-edit"></i> 
                                        </a>
                                    
                                        <form class="d-inline" action="{{ route('agency_projects.destroy', $agencyProject->id)}}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-clean btn-icon"
                                                type="submit">
                                                <i class="la la-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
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
