@extends('layouts.admin')

@section('title', 'Purchase Orders')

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

            @foreach($purchaseOrderStates as $purchaseOrderState)
                <a href="{{ route('purchaseOrders.index', strtolower(str_replace(' ', '-', $purchaseOrderState))) }}" class="@if($state == $purchaseOrderState) btn btn-success @else text-muted @endif font-weight-bold mr-4">
                    {{ $purchaseOrderState }}
                </a>
            @endforeach

        </div>
        <!--end::Info-->

    </div>
</div>

{{-- Purchase Orders Items table --}}
<x-items-table 
    :items="$purchaseOrders"
    :modelName="'PurchaseOrder'"
    :columns="['supplier:name', 'purchase_order_no', 'name', 'created_at', 'updated_at', 'state']"
    :actionLinks="['show']"
    :hideCardToolbar="true"
/>
{{-- Purchase Orders Items table --}}

@endsection
