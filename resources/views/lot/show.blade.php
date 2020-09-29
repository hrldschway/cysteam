@extends('layouts.admin')

@section('title', 'Show Lot')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Lot Info</div>

                <div class="card-body">
                    {{-- Lot --}}
                    <div class="form-group row">
                        <label for="lot_number" class="col-md-3 col-form-label text-md-right">Lot Number:</label>

                        <div class="col-md-6">
                            <label for="lot_number" class="col-md-9 col-form-label text-md-left">{{ $lot->lot_number }}</label>
                        </div>
                    </div>
                    {{-- Lot --}}

                    {{-- Expiration Date --}}
                    <div class="form-group row">
                        <label for="expiration_date" class="col-md-3 col-form-label text-md-right">Expiration Date:</label>

                        <div class="col-md-6">
                            <label for="expiration_date" class="col-md-9 col-form-label text-md-left">{{ $lot->expiration_date }}</label>
                        </div>
                    </div>
                    {{-- Expiration Date --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
