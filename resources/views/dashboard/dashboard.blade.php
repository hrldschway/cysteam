@extends('layouts.admin')

@section('title', 'Dashboard')

@section('showDateFilter', true)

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
<div class="row">
    <div class="col-xl-9">
        <div class="card card-custom card-stretch gutter-b">
            <!--begin::Header-->
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="card-title align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Sales by Municipality Graph</span>
                    <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                </h3>
            </div>
            <!--end::Header-->
            <!--begin::Body-->
            <div class="card-body pt-2">
                <div id="sales_by_municipality" style="height: 400px;"></div>
            </div>
            <!--end::Body-->
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
    const chart = new Chartisan({
        el: '#sales_chart',
        url: "@chart('sales_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors('#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF')
            .datasets(['bar', 'line'])
            .axis(true)
            .tooltip()
    });

    const chart2 = new Chartisan({
        el: '#sales_by_municipality',
        url: "@chart('sales_by_municipality')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#08c9c0', '#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF'])
            .datasets([{
                    type: 'pie',
                    radius: ['35%', '80%']
                }, ])
            .axis(false)
            .tooltip()
    });
    </script>
@endsection
