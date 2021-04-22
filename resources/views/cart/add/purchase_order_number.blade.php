@extends('layouts.admin')

@section('title', 'Add Purchase Order Number')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Add Purchase Order Number</h3>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('cart.storePurchaseOrderNumber', $cart->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group row">
                        <label for="po_number" class="col-md-4 col-form-label text-md-right">Purchase Order Number:</label>
                    
                        <div class="col-md-6">
                            <input id="po_number" type="text" class="form-control @error('po_number') is-invalid @enderror" name="po_number" value="{{ old('po_number', $cart->po_number ?? null) }}" placeholder="Purchase Order Number" required autofocus>
                    
                            @error('po_number')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                             @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Add
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
