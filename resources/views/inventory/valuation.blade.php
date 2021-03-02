@extends('layouts.admin')

@section('title', 'Inventory Valuation')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-muted">Inventories</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Valuations</a>
    </li>
@endsection

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Total Inventory Value</th>
                                <th>Total Retail Value</th>
                                <th>Potential Profit</th>
                                <th>Margin</th>
                            </tr>
                        </thead>

                        <tbody>
                                <tr>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                @money($total_inventory_value, 'PHP')
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                @money($total_retail_value, 'PHP')
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                @money($potential_profit, 'PHP')
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ number_format($margin, 2) }}%
                                            </span>
                                        </div>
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

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Inventory Valuation
            </h3>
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
                                <th></th>
                            </tr>
                        </thead>



                        <tbody>
                            @foreach($items as $item)
                            @php
                                $retailValue = $item->inventories->sum('quantity') * $item->price;
                                $itemCost = 0;
                                foreach ($item->inventories as $inventory) {
                                    $itemCost += $inventory->quantity * $item->purchase_price;
                                }
                                $salesLessCost = $retailValue - $itemCost;
        
                                if ($salesLessCost && $retailValue) {
                                    $margin = ($salesLessCost / $retailValue) * 100;
                                } else {
                                    $margin = 0;
                                }   
                            @endphp

                            @if($margin <= 0)
                                <tr class="table-danger">
                            @else
                                <tr>
                            @endif
                                    <td>    
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                <a href="{{ route('items.show', $item->id) }}">{{ $item->name }}</a>
                                            </span>
                                        </div>
                                    </td>

                                    <td>    
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $item->inventories->sum('quantity') }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                @money($item->purchase_price, 'PHP')
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                @money($item->inventories->sum('quantity') * $item->purchase_price, 'PHP')
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                @money($item->inventories->sum('quantity') * $item->price, 'PHP')
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                @money(($item->inventories->sum('quantity') * $item->price) - ($item->inventories->sum('quantity') * $item->purchase_price), 'PHP')
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">


                                                {{ number_format($margin, 2) }}%
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <a href="{{ route('inventories.valuationDetails', $item->id) }}"
                                            class="btn btn-sm btn-clean btn-icon">
                                            <i class="la la-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                        </tbody>
                    @endforeach
                    </table>
                    <!--end: Datatable-->
                    @if(method_exists($items, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $items->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->
@endsection