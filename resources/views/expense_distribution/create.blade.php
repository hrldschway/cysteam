@extends('layouts.admin')

@section('title', 'Add Expense Distribution')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('expenses.show', $expense->id) }}" class="text-primary">Expense Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Expense Distribution</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create Expense Distribution</h3>
            </div>

            <div class="card-body">
                <form class="form-app-create" id="expense-distribution-form" method="POST" action="{{ route('expenseDistributions.store', $expense->id) }}">
                    @csrf
                    @include('expense_distribution._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button id="create-expense-distribution" type="submit" class="btn btn-primary btn-app-create">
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