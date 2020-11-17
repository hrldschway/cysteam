@extends('layouts.admin')

@section('title', 'Inventory Valuation')

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Inventory Valuation
            </h3>
        </div>
        <div class="card-toolbar">

            {{-- Edit Button --}}
            {{-- <a href="{{ route('inventories.edit', $inventory->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i>
            </a> --}}
            {{-- Edit Button --}}

            {{-- Delete Button --}}
            {{-- <form class="d-inline" action="{{ route('inventories.destroy', $inventory->id)}}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger font-weight-bolder m-2"
                    type="submit">
                    <i class="icon-xl la la-trash"></i>
                </button>
            </form> --}}
            {{-- Delete Button --}}

        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>In Stock</th>
                                <th>Cost</th>
                                <th>Inventory Value</th>
                                <th>Retail Value</th>
                                <th>Potential Profit</th>
                                <th>Margin</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($inventories as $inventory)
                                <tr>
                                    <td>    
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $inventory->medicine->name }}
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
                                                {{ $inventory->medicine->item_price }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ number_format($inventory->quantity * str_replace(',', '', $inventory->medicine->item_price), 2) }}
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
                                        
                                    </td>
                                    <td>
                                        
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