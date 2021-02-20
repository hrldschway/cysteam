@extends('layouts.admin')

@section('title', 'Edit Account Title')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Account Title</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('chartOfAccounts.accountTitleUpdate', [$chartOfAccount->id, $accountTitle->id]) }}">
                        @csrf
                        @method('PUT')
                        @include('chart_of_account.account_title._form')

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
