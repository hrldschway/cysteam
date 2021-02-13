@extends('layouts.admin')

@section('header')
<!--begin::Subheader-->
<div class="subheader py-2 py-lg-4  subheader-solid " id="kt_subheader">
    <div class=" container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">

            <!--begin::Page Title-->
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Sales Performance Dashboard</h5>
            <!--end::Page Title-->
        </div>
        <!--end::Info-->

        <x-date-filter :filter="$filter"/>
    </div>
</div>
<!--end::Subheader-->
@endsection

@section('content')

<div class="row">
    <div class="col-xl-12">
        @include('dashboard.todays_statistic')
    </div>
</div>

<!--begin::Row-->
<div class="row">
    <div class="col-xl-3">
        @include('dashboard.stats')
    </div>

    <div class="col-xl-9">
        <div class="card card-custom card-stretch gutter-b">
            <!--begin::Header-->
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="card-title align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Gross Sales Graph</span>
                    <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                </h3>
            </div>
            <!--end::Header-->
            <!--begin::Body-->
            <div class="card-body pt-2">
                <div id="sales_chart" style="height: 400px;"></div>
            </div>
            <!--end::Body-->
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-6">
        @include('dashboard.top_selling')
    </div>
    <div class="col-xl-6">
        @include('dashboard.expiry_watcher')
    </div>
</div>
@endsection

@section('scripts')
    <!-- Charting library -->
    <script src="{{ asset('js/charts/echarts.min.js') }}"></script>
    <!-- Chartisan -->
    <script src="{{ asset('js/charts/chartisan_echarts.js') }}"></script>
    <!-- Your application script -->
    <script>
    const chart = new Chartisan({
        el: '#sales_chart',
        url: "@chart('sales_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors('#08c9c0')
            .datasets(['bar', 'line'])
            .axis(true)
            .tooltip()
    });
    </script>
@endsection
