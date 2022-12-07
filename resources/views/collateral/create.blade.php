@extends('layouts.admin')

@section('title', 'Add Collateral')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collaterals.index') }}" class="text-primary">Overview</a>
    </li>
    @if(App\Models\Borrower::whereId(request()->borrowerId)->exists())
        <li class="breadcrumb-item">
            <a href="{{ route('borrowers.show', request()->borrowerId) }}" class="text-primary">
                {{ App\Models\Borrower::find(request()->borrowerId)->customer->name }}
            </a>
        </li>
    @endif
    <li class="breadcrumb-item">
        <a class="text-muted">Create Collateral</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create Collateral</h3>
            </div>

            <div class="card-body">
                <form class="form-app-create" method="POST" action="{{ route('collaterals.store') }}">
                    @csrf
                    @include('collateral._form')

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
