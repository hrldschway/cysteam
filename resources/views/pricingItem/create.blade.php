@extends('layouts.admin')

@section('title', 'Create Pricing Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('pricings.show', $pricing->id) }}" class="text-primary">Pricing</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Pricing Item</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title">Create Pricing Item</h3>
                </div>

                <div class="card-body">
                    <!--begin::Form-->
                    <form method="POST" action="{{ route('pricingItems.store', $pricing->id) }}">
                        @csrf

                        @include('pricingItem._form')

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Create
                                </button>
                            </div>
                        </div>
                    </form>
                    <!--end::Form-->
                </div>

            </div>
            <!--end::Card-->
        </div>
    </div>
@endsection
