@extends('layouts.admin')

@section('title', 'Edit Inventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-primary">Inventories</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.show', $inventory->id) }}" class="text-primary">
            Inventory Details
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Inventory</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Inventory</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('inventories.update', $inventory->id) }}">
                        @csrf
                        @method('PUT')

                        {{-- Purchase Price --}}
                        <div class="form-group row">
                            <label for="purchase_price" class="col-md-4 col-form-label text-md-right">Purchase Price:</label>

                            <div class="col-md-6">
                                <input id="purchase_price" type="text" class="form-control text-right 
                                    @error('purchase_price') is-invalid @enderror" name="purchase_price" 
                                    value="{{ old('purchase_price', $inventory->purchase_price ?? null) }}" 
                                    placeholder="Purchase Price" required>

                                @error('purchase_price')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Purchase Price --}}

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
