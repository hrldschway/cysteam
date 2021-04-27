@extends('layouts.admin')

@section('title', 'Add Delivery Receipt Number')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Add Sales Invoice Number</h3>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('collections.storeSalesInvoiceNumber', [$customer->id, $cart->id]) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group row">
                        <label for="si_number" class="col-md-4 col-form-label text-md-right">Sales Invoice Number:</label>
                    
                        <div class="col-md-6">
                            <input id="si_number" type="text" class="form-control @error('si_number') is-invalid @enderror" name="si_number" value="{{ old('si_number', $cart->si_number ?? null) }}" placeholder="Sales Invoice Number" required autofocus>
                    
                            @error('si_number')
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
