@extends('layouts.admin')

@section('title', 'Add Trucking Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.index') }}" class="text-primary">Truckings</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.show', $trucking->id) }}" class="text-primary">Trucking Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Add Trucking Item</a>
    </li>
@endsection

@section('content')
    @livewire('trucking-items.form', ['truckingId' => $trucking->id], 
        key(time() . '-trucking-items-' . $truckingItem->id))
{{-- <div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Add Trucking Item</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('truckingItems.store', $trucking->id) }}">
                    @csrf
                    @include('trucking_item._form')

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
</div> --}}
@endsection
