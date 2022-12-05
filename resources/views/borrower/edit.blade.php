@extends('layouts.admin')

@section('title', 'Edit Bad Order')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.index') }}" class="text-primary">Borrower</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.show', $borrower->id) }}" class="text-primary">Borrower Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Borrower</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Borrower</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('borrowers.update', $borrower->id) }}">
                            @csrf
                            @method('PUT')
                            @include('borrower._form')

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
