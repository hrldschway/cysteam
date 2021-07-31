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
</div>
@endsection

@section('scripts')
    <script>
    const chart = new Chartisan({
        el: '#sales_chart',
        url: "@chart('sales_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors('#34eb59')
            .datasets([
                {
                type: 'line',
                smooth: false,
                lineStyle: { width: 2 },
                symbolSize: 7,
                animationEasing: 'cubicInOut',
                areaStyle: {
                        opacity: 0.8,
                        color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                            offset: 0,
                            color: 'rgba(52, 235, 89, .5)'
                        }, {
                            offset: 1,
                            color: 'rgba(52, 235, 89, .5)'
                        }])
                    }
                },
                'bar',
            ])
            .axis(true)
            .tooltip()
    });
    </script>
@endsection
