@extends('layouts.admin')

@section('title', 'Add Account Title')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Add Account Title</h3>
            </div>

            <div class="card-body">
                <form class="form-app-create" method="POST" action="{{ route('chartOfAccounts.accountTitleStore', $chartOfAccount->id) }}">
                    @csrf
                    @include('chart_of_account.account_title._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-app-create">
                                Add
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
