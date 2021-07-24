@extends('layouts.admin')

@section('title', 'Attach User')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('employees.index') }}" class="text-primary">Employees</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('employees.show', $employee->id) }}" class="text-primary">Employee Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Attach User</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Attach User</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('employees.attachUserStore', $employee->id) }}">
                            @csrf
                            @method('PUT')
                            
                            <div class="form-group row">
                                <label for="user" class="col-md-4 col-form-label text-md-right">User:</label>
                            
                                <div class="col-md-6">
                                    <select name="user_id" class="form-control searchable-select" id="user_id" data-placeholder="Select user" required>
                                        <option value=""></option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}"
                                                @if((isset($employee) && $employee->user_id == $user->id)
                                                || (request()->userId && request()->userId == $user->id))
                                                selected="selected"
                                                @endif>
                                                {{ ucwords($user->email) }}
                                            </option>
                                        @endforeach
                                    </select>
                            
                                    @error('user_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                     @enderror
                                </div>

                                <a href="{{ route('users.create', ['from' => url()->current(),
                                 'employeeId' => isset($employee) && $employee->user_id ? $employee->user_id : request()->userId]) }}" class="btn-sm btn-light">
                                    <i class="icon-xl la la-plus"></i>
                                </a>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">
                                        Attach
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
