@extends('layouts.admin')

@section('title', 'Stock Adjustments')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Stock Adjustments</a>
    </li>
@endsection

@section('content')

<div class="subheader py-2 py-lg-6  subheader-solid " id="kt_subheader">
    <div class=" container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">

            <!--begin::Page Title-->
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Filter</h5>
            <!--end::Page Title-->

            <!--begin::Action-->
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>

            @foreach($stockAdjustmentTransactions as $stockAdjustmentTransaction)
                @if (!($stockAdjustmentTransaction == 'Return' || $stockAdjustmentTransaction == 'Trucking'))
                    <a href="{{ route('stockAdjustments.index', strtolower(str_replace(' ', '-', $stockAdjustmentTransaction))) }}" class="@if($transaction == $stockAdjustmentTransaction) btn btn-success @else text-muted @endif font-weight-bold mr-4">
                        {{ $stockAdjustmentTransaction }}
                    </a>
                @endif
            @endforeach

        </div>
        <!--end::Info-->

    </div>
</div>

<div id="stock-adjustments">
{{-- Items Table --}}
<x-items-table 
    :items="$stockAdjustments" 
    :modelName="'StockAdjustment'"
    :columns="['transaction','item:name','receipt_number','notes','quantity']"
    :actionLinks="['none']"
    :appendedRequests="['transaction' => $transaction]"
/>
{{-- Items Table --}}
</div>
@endsection
