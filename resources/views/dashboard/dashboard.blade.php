@extends('layouts.admin')

@section('header')
<!--begin::Subheader-->
<div class="subheader py-2 py-lg-4  subheader-solid " id="kt_subheader">
    <div class=" container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">

            <!--begin::Page Title-->
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Dashboard</h5>
            <!--end::Page Title-->
        </div>
        <!--end::Info-->

        <x-date-filter :filter="$filter"/>
    </div>
</div>
<!--end::Subheader-->
@endsection

@section('content')

<!--begin::Row-->
<div class="row">
    <div class="col-xl-4">
        @include('dashboard.stats')
    </div>

    <div class="col-xl-4">
        @include('dashboard.sales_by_payment')
    </div>

    <div class="col-xl-4">
        @include('dashboard.top_selling')
    </div>
</div>

<div class="row">
    <div class="col-xl-12">
        @include('dashboard.expiry_watcher')
    </div>
</div>
@endsection
