@extends('layouts.admin')

@section('title', 'Update Company Detail')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('companyDetails.index') }}" class="text-primary">Company Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Company {{ ucwords(str_replace('-', ' ', $type)) }}</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Edit Company {{ ucwords(str_replace('-', ' ', $type)) }}</h3>
            </div>

            <div class="card-body">
                @if($companyDetail->type == App\Enums\CompanyDetailType::LOGO())
                    <img src="{{ $companyDetail->content }}" class="rounded mb-4 mx-auto d-block img-thumbnail text-center" style="width: 300px">
                @endif

                <form method="POST" action="{{ route('companyDetails.update', [$companyDetail->id, $type]) }}" enctype="multipart/form-data">
                    @csrf
                    
                    @method('PUT')

                    @livewire('company-details.form', ['selectedType' => $type, 'companyDetail' => $companyDetail])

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
@endsection
