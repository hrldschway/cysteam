@extends('layouts.admin')

@section('title', 'Edit Pricing Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('pricings.index') }}" class="text-primary">Pricings</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('pricings.show', $pricing->id) }}" class="text-primary">Pricing Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Pricing Item</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title"> Edit Pricing Item </h3>
                </div>

                <div class="card-body">
                    <!--begin::Form-->
                    <form method="POST" action="{{ route('pricingItems.update', [$pricing->id, $pricingItem->id]) }}">
                        @csrf
                        
                        @method('PUT')
                        
                        @include('pricingItem._form')

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Update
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
