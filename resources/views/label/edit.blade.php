@extends('layouts.admin')

@section('title', 'Edit Label')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('labels.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('labels.show', $label->id) }}" class="text-primary">Label Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Label</a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Label</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('labels.update', $label->id) }}">
                        @csrf
                        @method('PUT')
                        @include('label._form')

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
