@extends('layouts.admin')

@section('title', 'Add Role')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.roles.index') }}" class="text-primary">Roles</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.roles.show', $role->id) }}" class="text-primary">Role Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Add Permission</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Add Permission</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.roles.add-permission-store', $role->id) }}">
                            @csrf
                            @method('PUT')
                            
                            <div class="form-group row">
                                <label for="user" class="col-md-4 col-form-label text-md-right">Permission:</label>
                            
                                <div class="col-md-6">
                                    <select name="permission_id" class="form-control searchable-select" id="permission_id" data-placeholder="Select permission" required>
                                        <option value=""></option>
                                        @foreach ($permissions as $permission)
                                            <option value="{{ $permission->id }}">
                                                {{ ucwords($permission->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                            
                                    @error('permission_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                     @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">
                                        Add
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
