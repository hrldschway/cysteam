@extends('layouts.admin')

@section('title', 'Add Purchase Order Number')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Add Ship To</h3>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('cart.storeShipTo', $cart->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group row">
                        <label for="ship_to" class="col-md-4 col-form-label text-md-right">Ship To:</label>
                    
                        <div class="col-md-6">
                            <input id="ship_to" type="text" class="form-control @error('ship_to') is-invalid @enderror" name="ship_to" value="{{ old('ship_to', $cart->ship_to ?? null) }}" placeholder="Ship to" required autofocus>
                    
                            @error('ship_to')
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
