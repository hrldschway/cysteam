@extends('layouts.admin')

@section('title', 'Add Petty Cash Disbursement')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('pettyCashes.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('pettyCashes.show', $pettyCash->id) }}" class="text-primary">Petty Cash Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Petty Cash Disbursement</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create Petty Cash Disbursement</h3>
            </div>

            <div class="card-body">
                <form class="form-app-create" method="POST" action="{{ route('pettyCashDisbursements.store', $pettyCash->id) }}">
                    @csrf
                    @include('petty_cash_disbursement._form')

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
