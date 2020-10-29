@extends('layouts.admin')

@section('title', 'Purchase Requests')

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

            @foreach($purchaseRequestStates as $purchaseRequestState)
                <a href="{{ route('purchaseRequests.index', strtolower(str_replace(' ', '-', $purchaseRequestState))) }}" class="@if($state == $purchaseRequestState) btn btn-success @else text-muted @endif font-weight-bold mr-4">
                    {{ $purchaseRequestState }}
                </a>
            @endforeach

        </div>
        <!--end::Info-->

    </div>
</div>

<div id="purchase-requests">
    @include('purchase_requests._list')
</div>

@endsection
