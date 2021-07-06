@extends('layouts.admin')

@section('title', 'Create Payable')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payables.index') }}" class="text-primary">Payables</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Payable</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Create Payable</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('accountPayables.store') }}">
                        @csrf
                        @include('account_payable._form')

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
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
