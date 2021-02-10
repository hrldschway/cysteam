@extends('layouts.admin')

@section('title', 'Adjustment')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Adjustment</div>

            <div class="card-body">
                <form method="POST" action="{{ route('cart.adjustment', [$cart->id, $cartItem->id]) }}">
                    @csrf

                    <div class="form-group row">
                        <label for="state" class="col-md-4 col-form-label text-md-right">Transaction:</label>
                        <div class="col-md-7">
                            <select name="state" class="form-control @error('state') is-invalid @enderror" id="state">
                                @foreach ($cartItemStates as $cartItemState)
                                    <option value="{{ $cartItemState }}" {{ (isset($cartItem) && $cartItem->state == $cartItemState ? 'selected' : null) }}>{{ ucwords($cartItemState) }}</option>
                                @endforeach
                            </select>

                            @error('state')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="notes" class="col-md-4 col-form-label text-md-right">Notes:</label>

                        <div class="col-md-7">
                            <textarea id="notes" placeholder="Enter notes" class="form-control @error('notes') is-invalid @enderror" rows="3" name="notes">{{ old('notes', $stockAdjustment->notes ?? null) }}</textarea>

                            @error('notes')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="adjust_quantity" class="col-md-4 col-form-label text-md-right">Adjust Quantity:</label>

                        <div class="col-md-7">
                            <input name="adjust_quantity" type="number" class="form-control @error('adjust_quantity') is-invalid @enderror" value="{{ old('adjust_quantity', $cartItem->quantity) }}" placeholder="Adjust quantity" required>
                            <i class="text-muted text-sm">Quantity: {{ $cartItem->quantity }}</i>

                            @error('adjust_quantity')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-md-7 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Save Changes
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
