@extends('layouts.admin')

@section('title', 'Add Chart Of Account')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Add Chart Of Account</h3>
            </div>

            <div class="card-body">
                <form class="form-app-create" method="POST" action="{{ route('chartOfAccounts.store') }}">
                    @csrf
                    @include('chart_of_account._form')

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
