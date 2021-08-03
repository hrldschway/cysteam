@extends('layouts.admin')

@section('title', 'Section')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Section</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Section
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/section.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">                
                        The Store Section table contains the physical division of the store into sections. You can register the size of each section and enter the date when stock was last checked. The Section Shelf table contains the break down of each section into shelves (or area).
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary" href="{{ route('sections.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Section
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
