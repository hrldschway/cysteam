@extends('layouts.admin')

@section('title', 'Create Losses and Brokerage')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('lossesBrokerages.index') }}" class="text-muted">Losses and Brokerage</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Create Losses and Brokerage</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create Losses and Brokerage</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('lossesBrokerages.store') }}">
                    @csrf
                    @include('losses_brokerage._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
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
