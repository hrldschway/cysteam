@extends('layouts.admin')

@section('title', 'Edit Claim Type')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('claimTypes.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('claimTypes.show', $claimType->id) }}" class="text-primary">Claim Type Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Claim Type</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Claim Type</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('claimTypes.update', $claimType->id) }}">
                            @csrf
                            @method('PUT')
                            @include('claim_type._form')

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
