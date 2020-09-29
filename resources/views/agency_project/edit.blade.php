@extends('layouts.admin')

@section('title', 'Edit Agency Project')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Agency Project</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('agency_projects.update', $agency_project->id) }}">
                        @csrf
                        @method('PUT')
                        @include('agency_project._form')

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
