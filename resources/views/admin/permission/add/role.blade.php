@extends('layouts.admin')

@section('title', 'Add Role')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.permissions.index') }}" class="text-primary">Permissions</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.permissions.show', $permission->id) }}" class="text-primary">Permission Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Add Role</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Add Role</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.permissions.add-role-store', $permission->id) }}">
                            @csrf
                            @method('PUT')
                            
                            <div class="form-group row">
                                <label for="user" class="col-md-4 col-form-label text-md-right">Role:</label>
                            
                                <div class="col-md-6">
                                    <select name="role_id" class="form-control searchable-select" id="role_id" data-placeholder="Select role" required>
                                        <option value=""></option>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}">
                                                {{ ucwords($role->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                            
                                    @error('role_id')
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
