@extends('layouts.admin')

@section('title', 'Edit Purchase Planning')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchasePlannings.index') }}" class="text-primary">Purchase Planning</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('purchasePlannings.show', $purchasePlanning->id) }}" class="text-primary">Purchase Planning Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Purchase Planning</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Purchase Planning</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('purchasePlannings.update', $purchasePlanning->id) }}">
                            @csrf
                            @method('PUT')
                            @include('purchase_planning._form')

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
