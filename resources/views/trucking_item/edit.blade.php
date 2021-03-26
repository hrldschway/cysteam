@extends('layouts.admin')

@section('title', 'Adjust Trucking Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.index') }}" class="text-primary">Truckings</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.show', $trucking->id) }}" class="text-primary">Trucking Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Adjust Trucking Item</a>
    </li>
@endsection

@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <!--begin::Card-->
            <div class="card">
                <div class="card-header">
                    <h3> Adjust Trucking Item </h3>
                </div>

                <div class="card-body">
                    <!--begin::Form-->
                    <form method="POST" action="{{ route('truckingItems.update', [$trucking->id, $truckingItem->id]) }}">
                        @csrf
                        @method('PUT')
                        {{-- @include('trucking_item._form') --}}

                        <div class="form-group row">
                            <label for="trucking_id" class="col-md-4 col-form-label text-md-right">Trucking:</label>
                            <label for="trucking_id" class="col-md-6 col-form-label pr-7">{{ $trucking->name }}</label>
                            <input type="hidden" name="trucking_id" value="{{ $trucking->id }}">
                        </div>
                        
                        <div class="form-group row">
                            <label for="item_id" class="col-md-4 col-form-label text-md-right">Trucking:</label>
                            <label for="item_id" class="col-md-6 col-form-label pr-7">{{ $truckingItem->item->name }}</label>
                            <input type="hidden" name="item_id" value="{{ $truckingItem->item_id }}">
                        </div>
                        
                        <div class="form-group row">
                            <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>
                        
                            <div class="col-md-6">
                                <input id="quantity" type="number" min="0" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $truckingItem->quantity ?? null) }}" placeholder="Quantity" required>
                        
                                @error('quantity')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary mr-2">Adjust</button>
                            </div>
                        </div>
                    </form>
                    <!--end::Form-->
                </div>

            </div>
            <!--end::Card-->
        </div>
    </div>
</div>
@endsection
