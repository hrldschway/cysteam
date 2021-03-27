@extends('layouts.admin')

@section('title', 'Edit Section')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('sections.index') }}" class="text-primary">Sections</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('sections.show', $section->id) }}" class="text-primary">Section Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Section</a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Section</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('sections.update', $section->id) }}">
                        @csrf
                        @method('PUT')
                        @include('section._form')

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
