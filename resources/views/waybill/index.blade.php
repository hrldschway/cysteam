@extends('layouts.admin')

@section('title', 'Create Waybill')

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Waybill
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('waybills.create') }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i> New Record
            </a>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search for..."/>
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="button">Search</button>
                        </div>
                    </div>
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
                                <th>Transaction No.</th>
                                <th>Voyage No.</th>
                                <th>Carrier</th>
                                <th>Shipper</th>
                                <th>Consignee</th>
                                <th>Origin</th>
                                <th>Destination</th>
                                <th>Mode of Payment</th>
                                <th>Shipped Date</th>
                                <th>Received Date</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($waybills as $waybill)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">{{ strToUpper(substr($waybill->transaction_number, 0, 3)) }}</div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                    {{ $waybill->transaction_number }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                 {{ $waybill->voy_no }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $waybill->carrier }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $waybill->shipper }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $waybill->consignee }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $waybill->origin }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $waybill->destination }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $waybill->mode_of_payment}}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $waybill->shipped_date }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $waybill->received_date }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('waybills.show', $waybill->id) }}" class="btn btn-sm btn-clean btn-icon"> 
                                            <i class="la la-eye"></i>
                                        </a>
                                        <a href="{{ route('waybills.edit', $waybill->id) }}" class="btn btn-sm btn-clean btn-icon" title="Edit details"> 
                                            <i class="la la-edit"></i> 
                                        </a>
                                    
                                        <form class="d-inline" action="{{ route('waybills.destroy', $waybill->id)}}" method="post">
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


