@extends('layouts.admin')

@section('title', 'Show Lot')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('lots.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Lot Details</a>
    </li>
@endsection

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Lot Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('lots.edit', $lot->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i>
            </a>

            <form class="d-inline" action="{{ route('lots.destroy', $lot->id)}}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger font-weight-bolder m-2" type="submit">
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
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Lot Number</span>
                                </td>
                                <td>
                                    {{ $lot->lot_number }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Expiration Date</span>
                                </td>
                                <td>
                                    {{ $lot->expiration_date }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Days Remaining</span>
                                </td>
                                <td>
                                    {{ Carbon\Carbon::parse($lot->expiration_date)->diffForHumans()  }}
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

{{-- Items Table --}}
<x-items-table :items="$inventories" :modelName="'Inventory'" :columns="['item:name', 'purchase_price', 'quantity', 'warehouse:name', 'purchase_date']" :header="['routeText' => 'Add Inventory']"/>
{{-- Items Table --}}

@endsection
