@extends('layouts.admin')

@section('title', 'Show Inventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-primary">Overview</a>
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
            <div class="card-toolbar">
                <a href="{{ route('inventories.edit', $inventory->id) }}" class="btn btn-primary">
                    <i class="icon-xl la la-pencil" text-success mr-5></i>
                </a>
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
                                        <span class="text-muted"> Item Name:</span>
                                    </td>
                                    <td>
                                        @if ($inventory->item)
                                            <a
                                                href="{{ route('items.show', $inventory->item->id) }}">{{ $inventory->item->name }}</a>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Brand:</span>
                                    </td>
                                    <td>
                                        @if ($inventory->brand)
                                            <a
                                                href="{{ route('brands.show', $inventory->brand->id) }}">{{ $inventory->brand->name }}</a>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> User:</span>
                                    </td>
                                    <td>
                                        @if ($inventory->user)
                                            <a
                                                href="{{ route('users.show', $inventory->user->id) }}">{{ $inventory->user->name }}</a>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Cost:</span>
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

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Warehouse:</span>
                                    </td>
                                    <td>
                                        @if ($inventory->warehouse)
                                            <div class="row justify-content-between">
                                                <a href="{{ route('warehouses.show', $inventory->warehouse->id) }}"
                                                    class="ml-4 mt-2 btn-link">
                                                    {{ $inventory->warehouse->name }}
                                                </a>

                                                <div class="mr-4">
                                                    <a href="{{ route('inventories.detachWarehouse', $inventory->id) }}"
                                                        class="btn-link">
                                                        <button class="btn btn-sm btn-danger btn-icon" type="submit"
                                                            data-toggle="tooltip" title='Detach Warehouse'>
                                                            <i class="la la-trash"></i>
                                                        </button>
                                                    </a>
                                                </div>
                                            </div>
                                        @else
                                            <div class="row justify-content-end mr-3">
                                                <a href="{{ route('inventories.attachWarehouseForm', $inventory->id) }}"
                                                    class="btn btn-sm btn-primary btn-icon" data-toggle="tooltip"
                                                    data-title="Attach Warehouse">
                                                    <i class="flaticon-add icon-md"></i>
                                                </a>
                                            </div>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Lot Number:</span>
                                    </td>
                                    <td>
                                        {{ $inventory->lot_number }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Expiration Date:</span>
                                    </td>
                                    <td>
                                        @if ($inventory->expiration_at)
                                            {{ Carbon\Carbon::parse($inventory->expiration_at)->diffForHumans() }}
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Purchase Date:</span>
                                    </td>
                                    <td>
                                        @if ($inventory->purchase_date)
                                            {{ Carbon\Carbon::parse($inventory->purchase_date)->diffForHumans() }}
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Source:</span>
                                    </td>
                                    <td>
                                        @if ($inventory->purchaseOrderItem)
                                            <a
                                                href="{{ route('purchaseOrders.show', $inventory->purchaseOrderItem->purchaseOrder->id) }}">
                                                {{ $inventory->purchaseOrderItem->purchaseOrder->name }}
                                                ({{ $inventory->purchaseOrderItem->purchaseOrder->purchase_order_no }})
                                            </a>
                                        @elseif ($inventory->floatingInventory)
                                            <span>Floating Inventory</span>
                                        @elseif ($inventory->source)
                                            @switch($inventory->source_type)
                                                @case(App\Models\Inventory::class)
                                                    <a href="{{ route('inventories.show', $inventory->source_id) }}"
                                                        target="_blank">
                                                        Split Inventory of Inventory
                                                        #{{ $inventory->source_id }}
                                                    </a>
                                                @break

                                                @case(App\Models\InventoryWithdrawal::class)
                                                    <a href="{{ route('inventoryWithdrawals.show', $inventory->source->id) }}">
                                                        <span> Inventory Withdrawal </span>
                                                    </a>
                                                @break

                                                @case(App\Models\FloatingInventory::class)
                                                    <span> Floating Inventory </span>
                                                @break

                                                @case(App\Models\InventoryCountDiscrepancy::class)
                                                    <a
                                                        href="{{ route('inventoryCountDiscrepancies.index', $inventory->source->id) }}">
                                                        <span> Inventory Count Discrepancy </span>
                                                    </a>
                                                @break

                                                @case(App\Models\SalesReturnItem::class)
                                                    <a href="{{ route('salesReturns.show', $inventory->source->id) }}">
                                                        <span> Sales Return </span>
                                                    </a>
                                                @break

                                                @default
                                            @endswitch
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

    <div class="row">
        <div class="col-md-12">
            @livewire('inventories.split-inventory-list', ['inventoryId' => $inventory->id], key('split-inventory-list-' . $inventory->id))
        </div>
        {{-- Waybills Items Table --}}
        <div class="col-md-8">
            <x-items-table :items="$waybills" :modelName="'Waybill'" :columns="['transaction_number', 'carrier', 'shipper', 'consignee']" :listMode="'single'" :header="[
                'routeName' => 'inventories.attachWaybillForm',
                'routeParameters' => ['inventory' => $inventory->id],
                'routeText' => 'Attach Waybill',
            ]"
                :actionLinks="['show', 'destroy']" :detachParameters="[$inventory->id]" />
        </div>

        <div class="col-md-4">
            <x-items-table :items="$shelves" :modelName="'Shelve'" :columns="['name']" :header="[
                'routeName' => 'inventories.attachShelveForm',
                'routeParameters' => ['inventory' => $inventory->id],
                'routeText' => 'Attach Shelve',
            ]" :actionLinks="['show', 'destroy']"
                :detachParameters="[$inventory->id]" />
        </div>
        {{-- Waybills Items Table --}}

        {{-- Shelve Items Table --}}
        <div class="col-md-8">
            @include('inventory.history')
        </div>
        {{-- Shelve Items Table --}}
    </div>

@endsection
