@extends('layouts.admin')

@section('title', 'Item')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Item
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/items.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        Items can be products or services. You can use items when creating invoices and bills to have the price, tax, etc. fields populated.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary mr-2" href="{{ route('items.import') }}">
                        <i class="icon-xl la la-upload"></i> Import
                    </a>

                    <a class="btn btn-primary" href="{{ route('items.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Item
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
