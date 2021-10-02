@extends('layouts.admin')

@section('title', 'Add Announcement')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('announcements.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Announcement</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create Announcement</h3>
            </div>

            <div class="card-body">
                <form class="form-app-create" method="POST" action="{{ route('announcements.store') }}">
                    @csrf
                    @include('announcement._form')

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