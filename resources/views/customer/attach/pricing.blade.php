@extends('layouts.admin')

@section('title', 'Add Customer')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('customers.index') }}" class="text-primary">Customers</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('customers.show', $customer->id) }}" class="text-primary">Customer Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Attach Pricing</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Attach Pricing</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('customers.attachPricingStore', $customer->id) }}">
                        @csrf

                        <div class="form-group row">
                            <label for="pricing_id" class="col-md-4 col-form-label text-md-right">Pricings:</label>

                            <div class="col-md-6">
                                <select name="pricing_id" class="form-control searchable-select" id="pricing_id" data-placeholder="Select a mode of payment.">
                                    @foreach ($pricings as $pricing)
                                        <option value="{{ $pricing->id }}" {{ (isset($customer) && $customer->pricing_id == $pricing->id ? 'selected' : null) }}>{{ $pricing->name }}</option>
                                    @endforeach
                                </select>

                                @error('pricing_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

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
