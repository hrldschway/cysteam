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

            <a href="{{ route('purchaseRequests.index') }}?state=All" class="@if($state=='All') btn btn-light-primary @else text-muted @endif font-weight-bold mr-4">
                All
            </a>
            <a href="{{ route('purchaseRequests.index') }}?state=In+Progress" class="@if($state=='In Progress') btn btn-light-primary @else text-muted @endif  font-weight-bolder btn-sm mr-4">
                In-Progress
            </a>
            <a href="{{ route('purchaseRequests.index') }}?state=Review" class="@if($state=='Review') btn btn-light-primary @else text-muted @endif font-weight-bold mr-4">
                Review
            </a>
            <a href="{{ route('purchaseRequests.index') }}?state=Rejected" class="@if($state=='Rejected') btn btn-light-primary @else text-muted @endif font-weight-bold mr-4">
                Rejected
            </a>
            <a href="{{ route('purchaseRequests.index') }}?state=Approved" class="@if($state=='Approved') btn btn-light-primary @else text-muted @endif font-weight-bold mr-4">
                Approved
            </a>
            <!--end::Action-->
        </div>
        <!--end::Info-->

    </div>
</div>



<div id="purchase-requests">
    @include('purchase_requests._list')
</div>

@endsection
