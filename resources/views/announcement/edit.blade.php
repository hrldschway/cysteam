@extends('layouts.admin')

@section('title', 'Edit Announcement')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('announcements.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('announcements.show', $announcement->id) }}" class="text-primary">Announcement Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Announcement</a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Announcement</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('announcements.update', $announcement->id) }}">
                        @csrf
                        @method('PUT')
                        @include('announcement._form')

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
