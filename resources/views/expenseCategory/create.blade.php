@extends('layouts.admin')

@section('title', 'Add Expense Category')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Add Expense Category</h3>
            </div>

            <div class="card-body">
                <form class="form-app-create" method="POST" action="{{ route('expenseCategories.store') }}">
                    @csrf
                    @include('expenseCategory._form')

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
