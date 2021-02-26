@extends('layouts.admin')

@section('title', 'Adjust Trucking Item')

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title"> Adjust Trucking Item </h3>
                </div>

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

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">Adjust</button>
                    </div>
                </form>
                <!--end::Form-->

            </div>
            <!--end::Card-->
        </div>
    </div>
@endsection
