@extends('layouts.admin')

@section('title', 'Attach Salesman')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Attach Salesman</h3>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('cart.storeSalesman', $cart->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group row">
                        <label for="salesman_id" class="col-md-4 col-form-label text-md-right">Salesman:</label>
                    
                        <div class="col-md-6">
                            <select name="salesman_id" class="form-control searchable-select" id="salesman_id">
                                @foreach ($users as $salesman)
                                    <option value="{{ $salesman->id }}" {{ (isset($cart) && $cart->salesman_id == $salesman->id ? 'selected' : null) }}>{{ ucwords($salesman->name) }}</option>
                                @endforeach
                            </select>
                    
                            @error('salesman_id')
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
