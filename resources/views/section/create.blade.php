@extends('layouts.admin')

@section('title', 'Create Section')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('sections.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Section</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Create Section</h3>
                </div>

                <div class="card-body">
                    <form class="form-app-create" method="POST" action="{{ route('sections.store', ['from' => request()->from, 'categoryId' => request()->categoryId, 'brandId' => request()->brandId]) }}">
                        @csrf
                        @include('section._form')

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary btn-app-create">
                                    Create
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
