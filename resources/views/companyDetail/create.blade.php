@extends('layouts.admin')

@section('title', 'Add Company Detail')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('companyDetails.index') }}" class="text-primary">Company Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Company {{ ucwords(str_replace('-', ' ', $type)) }}</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create Company {{ ucwords(str_replace('-', ' ', $type)) }}</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('companyDetails.store', $type) }}" enctype="multipart/form-data">
                    @csrf
                    
                    @livewire('company-details.form', ['selectedType' => $type])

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
