@extends('layouts.admin')

@section('title', 'Add Inventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-primary">Inventories</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.show', $inventory->id) }}" class="text-primary">Inventory Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Attach Warehouse</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Attach Warehouse</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('inventories.attachWarehouseStore', $inventory->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group row">
                            <label for="warehouse_id" class="col-md-4 col-form-label text-md-right">Warehouses:</label>

                            <div class="col-md-6">
                                <select name="warehouse_id" class="form-control searchable-select" id="warehouse_id" data-placeholder="Select warehouse" required>
                                    <option value=""></option>
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}"
                                            @if((isset($inventory) && $inventory->warehouse_id == $warehouse->id)
                                            || (request()->warehouseId && request()->warehouseId == $warehouse->id))
                                            selected="selected"
                                            @endif>
                                            {{ $warehouse->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('warehouse_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <a href="{{ route('warehouses.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
                                <i class="icon-xl la la-plus"></i>
                            </a>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Attach
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
