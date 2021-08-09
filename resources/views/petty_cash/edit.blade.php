@extends('layouts.admin')

@section('title', 'Edit Petty Cash')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('pettyCashes.index') }}" class="text-primary">Petty Cashes</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('pettyCashes.show', $pettyCash->id) }}" class="text-primary">Petty Cash Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Petty Cash</a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Petty Cash</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('pettyCashes.update', $pettyCash->id) }}">
                        @csrf
                        @method('PUT')
                        @include('petty_cash._form')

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
