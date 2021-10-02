@extends('layouts.admin')

@section('title', 'Add Inventory Withdrawal Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryWithdrawals.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryWithdrawals.show', $inventoryWithdrawal->id) }}" class="text-primary">Inventory Withdrawal Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Inventory Withdrawal Item</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Create Inventory Withdrawal Item</h3>
                </div>

                <div class="card-body">
                    <form class="form-app-create" method="POST" action="{{ route('inventoryWithdrawalItems.store', $inventoryWithdrawal->id) }}">
                        @csrf
                        @include('inventory_withdrawal_item._form')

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
