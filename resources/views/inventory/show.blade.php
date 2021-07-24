@extends('layouts.admin')

@section('title', 'Show Inventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-primary">Inventories</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Inventory Details</a>
    </li>
@endsection

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Inventory Details
            </h3>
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
                                    <span class="text-muted"> Item Name:</span>
                                </td>
                                <td>
                                    @if($inventory->item)
                                        <a href="{{ route('items.show', $inventory->item->id) }}">{{ $inventory->item->name }}</a>
                                    @endif
                                </td>
                            </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Brand:</span>
                                    </td>
                                    <td>
                                        @if($inventory->brand)
                                            <a href="{{ route('brands.show', $inventory->brand->id) }}">{{ $inventory->brand->name }}</a>
                                        @endif
                                    </td>
                                </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> User:</span>
                                </td>
                                <td>
                                    @if($inventory->user)
                                        <a href="{{ route('users.show', $inventory->user->id) }}">{{ $inventory->user->name }}</a>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Purchase Price:</span>
                                </td>
                                <td>
                                    @money($inventory->purchase_price ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Quantity:</span>
                                </td>
                                <td>
                                    {{ $inventory->quantity }}
                                </td>
                            </tr>

                            {{-- <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Trade Type:</span>
                                </td>
                                <td>
                                    {{ $inventory->trade_type }}
                                </td>
                            </tr> --}}

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Warehouse:</span>
                                </td>
                                <td>
                                    @if($inventory->warehouse)
                                        <div class="row justify-content-between">
                                            <a href="{{ route('warehouses.show', $inventory->warehouse->id) }}"
                                                class="ml-4 mt-2 btn-link">
                                                {{ $inventory->warehouse->name }}
                                            </a>

                                            <div class="mr-4">
                                                <form class="d-inline" action="" method="post">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button class="btn btn-sm btn-danger btn-icon" data-toggle="tooltip"
                                                        data-title="Remove Warehouse" type="submit">
                                                        <i class="la la-trash mr-1"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @else
                                        <div class="row justify-content-end mr-3">
                                            <a href="{{ route('inventories.attachWarehouseForm', $inventory->id) }}"
                                                class="btn btn-sm btn-primary btn-icon" data-toggle="tooltip"
                                                data-title="Attach Warehouse">
                                                <i class="la la-plus"></i>
                                            </a>
                                        </div>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Purchase Date:</span>
                                </td>
                                <td>
                                    @if($inventory->purchase_date)
                                        {{ Carbon\Carbon::parse($inventory->purchase_date)->diffForHumans() }}
                                    @endif
                                </td>
                            </tr>

                            {{-- <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Inventory State:</span>
                                </td>
                                <td>
                                    {{ $inventory->state }}
                                </td>
                            </tr> --}}

                            @if($inventory->purchaseOrderItem)
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> From:</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('purchaseOrders.show', $inventory->purchaseOrderItem->purchaseOrder->id) }}">{{ $inventory->purchaseOrderItem->purchaseOrder->name }}</a>
                                    </td>
                                </tr>
                            @endif
                        </tbody>

                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

<div class="row">
    {{-- Waybills Items Table --}}
    <div class="col-md-8">
        <x-items-table 
            :items="$waybills" 
            :modelName="'Waybill'" 
            :columns="['transaction_number', 'carrier', 'shipper', 'consignee']" 
            :listMode="'single'" 
            :header="['routeName' => 'inventories.attachWaybillForm', 
                    'routeParameters' => ['inventory' => $inventory->id], 
                    'routeText' => 'Attach Waybill']" 
            :actionLinks="['show', 'destroy']" 
            :detachParameters="[$inventory->id]"
        />
    </div>
    {{-- Waybills Items Table --}}

    {{-- Lot Items Table --}}
    <div class="col-md-4">
        <x-items-table 
            :items="$lots" 
            :modelName="'Lot'" 
            :columns="['lot_number']" 
            :header="['routeName' => 'inventories.attachLotForm', 
                    'routeParameters' => ['inventory' => $inventory->id], 
                    'routeText' => 'Attach Lot']" 
            :listMode="'single'" 
            :actionLinks="['show', 'destroy']" 
            :detachParameters="[$inventory->id]" 
        />
    </div>
    {{-- Lot Items Table --}}

    {{-- Shelve Items Table --}}
    <div class="col-md-12">
        <x-items-table 
            :items="$shelves" 
            :modelName="'Shelve'" 
            :columns="['name']" 
            :header="['routeName' => 'inventories.attachShelveForm', 
                    'routeParameters' => ['inventory' => $inventory->id], 
                    'routeText' => 'Attach Shelve']" 
            :actionLinks="['show', 'destroy']" 
            :detachParameters="[$inventory->id]" />
    </div>
    {{-- Shelve Items Table --}}
</div>

@endsection
