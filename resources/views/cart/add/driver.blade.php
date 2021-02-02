@extends('layouts.admin')

@section('title', 'Add Driver')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Add Driver</h3>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('cart.storeDriver', $cart->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group row">
                        <label for="driver_id" class="col-md-4 col-form-label text-md-right">Driver:</label>
                    
                        <div class="col-md-6">
                            <select name="driver_id" class="form-control" id="driver_id">
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" {{ (isset($cart) && $cart->driver_id == $user->id ? 'selected' : null) }}>{{ ucwords($user->name) }}</option>
                                @endforeach
                            </select>
                    
                            @error('driver_id')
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
