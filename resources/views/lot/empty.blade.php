@extends('layouts.admin')

@section('title', 'Lot')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Lot
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/lot_number.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        A lot number is an identification number assigned to a particular quantity or lot of material from a single manufacturer. You can attach lot in Inventory Items.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary" href="{{ route('lots.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Lot
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
