@extends('layouts.admin')

@section('title', 'Edit Barangay')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('barangays.index') }}" class="text-primary">Barangays</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('barangays.show', $barangay->id) }}" class="text-primary">Barangay Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Barangay</a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Barangay</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('barangays.update', $barangay->id) }}">
                        @csrf
                        @method('PUT')
                        @include('barangay._form')

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Update
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
