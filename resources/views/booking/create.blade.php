@extends('layouts.admin')

@section('title', 'Add Booking')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.index') }}" class="text-muted">Bookings</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Create Booking</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create Booking</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('bookings.store') }}">
                    @csrf
                    
                    @include('booking._form')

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
