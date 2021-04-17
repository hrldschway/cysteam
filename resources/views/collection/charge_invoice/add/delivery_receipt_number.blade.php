@extends('layouts.admin')

@section('title', 'Add Delivery Receipt Number')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Add Delivery Receipt Number</h3>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('collections.storeDeliveryReceiptNumber', [$customer->id, $cart->id]) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group row">
                        <label for="dr_number" class="col-md-4 col-form-label text-md-right">Delivery Receipt Number:</label>
                    
                        <div class="col-md-6">
                            <input id="dr_number" type="text" class="form-control @error('dr_number') is-invalid @enderror" name="dr_number" value="{{ old('dr_number', $cart->dr_number ?? null) }}" placeholder="Delivery Receipt Number" required autofocus>
                    
                            @error('dr_number')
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
