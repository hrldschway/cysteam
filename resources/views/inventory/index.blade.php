@extends('layouts.admin')

@section('title', 'Create Inventory')

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Inventory
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('inventories.create') }}" class="btn btn-primary font-weight-bolder">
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
                                <th>Medicine</th>
                                <th>Purchase Price</th>
                                <th>Cost Price</th>
                                <th>Item Price</th>
                                <th>Quantity</th>
                                <th>Trade Type</th>
                                <th>Warehouse</th>
                                <th>Purchase Date</th>
                                <th>State</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($inventories as $inventory)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">{{ strToUpper(substr($inventory->medicine->name, 0, 3)) }}</div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                    {{ $inventory->medicine->name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                 {{ $inventory->purchase_price }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $inventory->cost_price }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $inventory->item_price }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $inventory->quantity }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $inventory->trade_type }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $inventory->warehouse }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $inventory->purchase_date }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                         <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $inventory->state }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('inventories.show', $inventory->id) }}" class="btn btn-sm btn-clean btn-icon"> 
                                            <i class="la la-eye"></i>
                                        </a>
                                        <a href="{{ route('inventories.edit', $inventory->id) }}" class="btn btn-sm btn-clean btn-icon" title="Edit details"> 
                                            <i class="la la-edit"></i> 
                                        </a>
                                    
                                        <form class="d-inline" action="{{ route('inventories.destroy', $inventory->id)}}" method="post">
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


