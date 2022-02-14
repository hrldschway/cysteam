@extends('layouts.admin')

@section('title', 'Update Cost')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryCountDiscrepancies.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Update Cost</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Update Cost</h3>
                </div>

                <div class="card-body">
                    <form class="form-app-create" method="POST" 
                        action="{{ route('inventoryCountDiscrepancies.inventoryPurchasePriceStore', $inventoryCountDiscrepancy->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group row d-flex align-items-center">
                            <label class="col-md-4 col-form-label text-md-right">Item:</label>
                            <div class="col-md-6">
                                <a href="{{ route('items.show', $inventoryCountDiscrepancy->item->id) }}">
                                    {{ object_get($inventoryCountDiscrepancy->item, 'name', null) }}
                                </a>
                            </div>
                        </div>

                        {{-- Cost --}}
                        <div class="form-group row d-flex align-items-center">
                            <label for="purchase_price" class="col-md-4 col-form-label text-md-right">Cost:</label>

                            <div class="col-md-6">
                                <div class="input-group">
                                    <input id="purchase_price" type="text" class="form-control @error('purchase_price') is-invalid @enderror" 
                                        name="purchase_price" value="{{ old('purchase_price', $inventoryCountDiscrepancy->inventory->purchase_price ?? null) }}"
                                        placeholder="Cost" required>

                                    @error('purchase_price')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        {{-- Cost --}}

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary btn-app-create">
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
