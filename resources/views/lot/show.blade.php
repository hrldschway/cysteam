@extends('layouts.admin')

@section('title', 'Show Lot')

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
                                <td class="text-danger">
                                    @if (Carbon\Carbon::parse($lot->expiration_date)->lt(Carbon\Carbon::now()))
                                        @if (Carbon\Carbon::parse($lot->expiration_date)->diffInDays(Carbon\Carbon::now()) < 7)
                                            Expired {{ number_format(Carbon\Carbon::parse($lot->expiration_date)->diffInDays(Carbon\Carbon::now())) }} days ago
                                        @elseif (Carbon\Carbon::parse($lot->expiration_date)->diffInDays(Carbon\Carbon::now()) < 31)
                                            Expired {{ number_format(Carbon\Carbon::parse($lot->expiration_date)->diffInWeeks(Carbon\Carbon::now())) }} weeks ago
                                        @elseif (Carbon\Carbon::parse($lot->expiration_date)->diffInDays(Carbon\Carbon::now()) < 365)
                                            Expired {{ number_format(Carbon\Carbon::parse($lot->expiration_date)->diffInMonths(Carbon\Carbon::now())) }} months ago
                                        @else
                                            Expired {{ number_format(Carbon\Carbon::parse($lot->expiration_date)->diffInYears(Carbon\Carbon::now())) }} years ago
                                        @endif
                                    @else
                                        @if (Carbon\Carbon::parse($lot->expiration_date)->diffInDays(Carbon\Carbon::now()) < 7)
                                            Expiration in {{ number_format(Carbon\Carbon::parse($lot->expiration_date)->diffInDays(Carbon\Carbon::now())) }} days
                                        @elseif (Carbon\Carbon::parse($lot->expiration_date)->diffInDays(Carbon\Carbon::now()) < 31)
                                            Expiration in {{ number_format(Carbon\Carbon::parse($lot->expiration_date)->diffInWeeks(Carbon\Carbon::now())) }} weeks
                                        @elseif (Carbon\Carbon::parse($lot->expiration_date)->diffInDays(Carbon\Carbon::now()) < 365)
                                            Expiration in {{ number_format(Carbon\Carbon::parse($lot->expiration_date)->diffInMonths(Carbon\Carbon::now())) }} months
                                        @else
                                            Expiration in {{ number_format(Carbon\Carbon::parse($lot->expiration_date)->diffInYears(Carbon\Carbon::now())) }} years
                                        @endif 
                                    @endif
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
<x-items-table :items="$inventories" :modelName="'Inventory'" :columns="['medicine:name', 'purchase_price', 'cost_price', 'quantity', 'trade_type', 'warehouse', 'purchase_date', 'state']" :header="['routeText' => 'Add Inventory']"/>
{{-- Items Table --}}

@endsection
