@extends('layouts.admin')

@section('title', 'Category')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Category
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/category.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        Item categories are defined to provide additional control functions for the sales documents and thus meet the demands resulting from different business transactions. 
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary" href="{{ route('categories.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Category
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
