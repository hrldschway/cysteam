@extends('layouts.admin')

@section('title', 'Edit Inventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-muted">Inventories</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.item', $inventory->item->id) }}" class="text-muted">
            {{ $inventory->item->name }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Edit Inventory</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Inventory</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('inventories.update', $inventory->id) }}">
                        @csrf
                        @method('PUT')
                        @include('inventory._form')

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Update
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
