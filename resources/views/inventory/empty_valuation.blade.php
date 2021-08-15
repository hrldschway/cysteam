@extends('layouts.admin')

@section('title', 'Inventory Valuation')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Inventory Valuation</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Inventory Valuation
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/inventories.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">                
                        Inventory valuation is an accounting practice that is followed by companies to find out the value of unsold inventory stock at the time they are preparing their financial statements. Inventory stock is an asset for an organization, and to record it in the balance sheet, it needs to have a financial value. This value can help you determine your inventory turnover ratio, which in turn will help you to plan your purchasing decisions. 
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
