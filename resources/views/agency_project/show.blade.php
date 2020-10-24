@extends('layouts.admin')

@section('title', 'Show Agency Project')

@section('content')

<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Agency Project Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('agencyProjects.edit', $agencyProject->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i> 
            </a> 

            <form class="d-inline" action="{{ route('agencyProjects.destroy', $agencyProject->id)}}" method="post">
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
                                    <span class="text-muted"> Agency</span>
                                </td>
                                <td>
                                    {{ $agencyProject->agency->name }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Name</span>
                                </td>
                                <td>
                                    {{ $agencyProject->name }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Contact Person</span>
                                </td>
                                <td>
                                    {{ $agencyProject->contact_person }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Contact Number</span>
                                </td>
                                <td>
                                    {{ $agencyProject->contact_number }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Estimated Budget</span>
                                </td>
                                <td>
                                    {{ $agencyProject->estimated_budget }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Mode of Payment</span>
                                </td>
                                <td>
                                    {{ $agencyProject->mode_of_payment }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Project Activity</span>
                                </td>
                                <td>
                                    {{ $agencyProject->project_activity }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Project State</span>
                                </td>
                                <td>
                                    {{ $agencyProject->state }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Due Date</span>
                                </td>
                                <td>
                                    {{ $agencyProject->due_date}} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Documents: </span>
                                </td>
                                <td>
                                    <a href="{{ route('medias.show', ['agencyProjects', $agencyProject->id]) }}" class="btn-link"> View Supporting Documents </a>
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

{{-- Purchase Order Items Table --}}
<x-items-table 
    :items="$purchaseOrders" 
    :modelName="'PurchaseOrder'" 
    :columns="['name', 'description', 'state']" 
    :header="[
        'routeName' => 'agencyProjects.attachPurchaseOrderForm', 
        'routeParameters' => $agencyProject->id, 
        'routeText' => 'Attach Purchase Order']" 
    :actionLinks="['show']" 
    :detachParameters="[$agencyProject->id]" 
/>
{{-- Purchase Order Items Table --}}

@endsection
