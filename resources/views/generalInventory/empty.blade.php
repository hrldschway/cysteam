@extends('layouts.admin')

@section('title', 'General Inventory')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">General Inventory</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        General Inventory
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/generals.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">                
                        An inventory ledger is a document or computer record that tracks inventory transactions. The total of all transactions listed in this ledger should match the total for the corresponding account in the general ledger. 
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
