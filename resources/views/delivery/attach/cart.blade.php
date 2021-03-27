@extends('layouts.admin')

@section('title', 'Attach Cart')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('deliveries.index') }}" class="text-primary">Deliveries</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('deliveries.show', $delivery->id) }}" class="text-primary">Delivery Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Attach Receipt</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Attach Receipt</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('deliveries.attachCart', $delivery->id) }}" enctype="multipart/form-data">
                    @csrf
                    
                    {{-- Cart --}}
                    <div class="form-group row">
                        <label for="cart_id" class="col-md-4 col-form-label text-md-right">Receipt:</label>
                        <div class="col-md-6">
                            <select name="cart_id" id="cart" class="form-control searchable-select @error('cart_id') is-invalid @enderror" data-placeholder="Select a cart.">
                                @foreach($carts as $cart)
                                <option value="{{ $cart->id }}">
                                        {{ $cart->reference_number }} - ({{ $cart->payment_type }})
                                    </option>
                                @endforeach
                            </select>
                            
                            @error('cart_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Cart --}}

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
