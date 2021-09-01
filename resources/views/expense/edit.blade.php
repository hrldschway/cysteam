@extends('layouts.admin')

@section('title', 'Edit Expense')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('expenses.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('expenses.show', $expense->id) }}" class="text-primary">Expense Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Expense</a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Expense</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('expenses.update', [$expense->id, 'truckingId' => request()->truckingId]) }}">
                        @csrf
                        @method('PUT')
                        @include('expense._form')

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
