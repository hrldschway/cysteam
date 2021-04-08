@extends('layouts.admin')

@section('title', 'Inventory Valuation Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-primary">Inventories</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.valuation') }}" class="text-primary">Valuation</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Valuation Details</a>
    </li>
@endsection

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Inventory Valuation Details
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12 table-responsive">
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
                            @foreach($item->inventories as $inventory)
                                <tr>
                                    <td>    
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                <a href="{{ route('items.show', $inventory->item->id) }}">{{ $inventory->item->name }}</a>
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
                                                {{ number_format($inventory->purchase_price, 2) }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ number_format($inventory->quantity * $inventory->purchase_price, 2) }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ number_format($inventory->quantity * $item->price, 2) }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ number_format(($inventory->quantity * $item->price) - ($inventory->quantity * $inventory->purchase_price), 2) }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ number_format(((($inventory->quantity * $item->price) - ($inventory->quantity * $inventory->purchase_price)) / ($inventory->quantity * $item->price)) * 100, 2) }}%
                                            </span>
                                        </div>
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