@extends('layouts.admin')

@section('title', 'Edit Shelve')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('shelves.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('shelves.show', $shelve->id) }}" class="text-primary">Shelve Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Shelve</a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Shelve</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('shelves.update', $shelve->id) }}">
                        @csrf
                        @method('PUT')
                        @include('shelve._form')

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
