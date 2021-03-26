@extends('layouts.admin')

@section('title', 'Edit Subinventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('subInventories.index') }}" class="text-primary">Sub Inventories</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('subInventories.show', $subInventory->id) }}" class="text-primary">Sub Inventory Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Sub Inventory</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Subinventory</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('subInventories.update', $subInventory->id) }}">
                            @csrf
                            @method('PUT')
                            @include('sub_inventory._form')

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
    </div>
@endsection
