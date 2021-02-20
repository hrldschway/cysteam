@extends('layouts.admin')

@section('title', 'Edit Chart Of Account')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Chart Of Account</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('chartOfAccounts.update', $chartOfAccount->id) }}">
                        @csrf
                        @method('PUT')
                        @include('chart_of_account._form')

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
