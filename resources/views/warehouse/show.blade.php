@extends('layouts.admin')

@section('title', 'Show Warehouse')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('warehouses.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Warehouse Details</a>
    </li>
@endsection

@section('content')
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Warehouse Details
            </h3>
        </div>
        <div class="card-toolbar">
            @if ($warehouse->inventories->count() <= 0)
                <form class="d-inline" action="{{ route('warehouses.destroy', $warehouse->id)}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger font-weight-bolder m-2"
                        type="submit">
                        <i class="icon-xl la la-trash"></i>
                    </button>
                </form>
            @endif
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer d-flex flex-col">
            <div class="row">
                <div class="col-sm-12">
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Name</span>
                                </td>
                                <td>
                                    {{ $warehouse->name }} 
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> No. Of Items</span>
                                </td>
                                <td>
                                    {{ $warehouse->inventories->count() }} 
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@livewire('warehouse.inventory', ['warehouseId' => $warehouse->id])
@livewire('warehouse.badstocks', ['warehouseId' => $warehouse->id])
@endsection

