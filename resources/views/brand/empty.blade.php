@extends('layouts.admin')

@section('title', 'Brand')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Brand
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/brand.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        A brand is a name, term, design, symbol or any other feature that identifies one seller's good or service as distinct from those of other sellers.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary" href="{{ route('brands.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Brand
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
