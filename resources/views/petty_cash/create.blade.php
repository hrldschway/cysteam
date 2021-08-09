@extends('layouts.admin')

@section('title', 'Add Petty Cash')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('pettyCashes.index') }}" class="text-primary">Petty Cashes</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Petty Cash</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create Petty Cash</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('pettyCashes.store') }}">
                    @csrf
                    @include('petty_cash._form')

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
