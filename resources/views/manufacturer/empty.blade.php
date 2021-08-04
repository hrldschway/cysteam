@extends('layouts.admin')

@section('title', 'Manufacturer')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Manufacturer</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Manufacturer
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/manufacturer.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        A manufacturer is a person or company that produces finished goods from raw materials by using various tools, equipment, and processes, and then sells the goods to consumers, wholesalers, distributors, retailers, or to other manufacturers for the production of more complex goods.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary" href="{{ route('manufacturers.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Manufacturer
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
