@extends('layouts.admin')

@section('title', 'Show Agency')

@section('content')

<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Agency Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('agencies.edit', $agency->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i> 
            </a> 

            <form class="d-inline" action="{{ route('agencies.destroy', $agency->id)}}" method="post">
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
                                    <span class="text-muted"> Municipality</span>
                                </td>
                                <td>
                                    {{ $agency->municipality->name }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Name</span>
                                </td>
                                <td>
                                    {{ $agency->name }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Address</span>
                                </td>
                                <td>
                                    {{ $agency->address }} 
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

{{-- Projects Items Table --}}
<x-items-table 
    :items="$projects"
    :modelName="'AgencyProject'" 
    :columns="['name', 'contact_person', 'contact_number', 'estimated_budget', 'mode_of_payment', 'state', 'due_date']"
    :header="['cardTitle' => 'Project']"
/>
{{-- Projects Items Table --}}


@endsection
