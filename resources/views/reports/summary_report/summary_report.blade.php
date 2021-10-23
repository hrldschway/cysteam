@extends('layouts.admin')

@section('title', 'Sales By Item')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="">Summary Report</a>
</li>
@endsection
@section('showDateFilter', true)

@section('content')
<div class="row">
    {{-- Receipts --}}
    <div class="col-xl-6">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $totalCartsCount }}</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Total Receipts
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-receipt text-success icon-3x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Receipts --}}

    {{-- Items --}}
    <div class="col-xl-6">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">@money($totalGrossProfitItems ?? 0, 'PHP')</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Total Sales of Items
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-box text-primary icon-3x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Items --}}

    {{-- Salespersons --}}
    @include('reports.summary_report.salesperson')
    {{-- Salespersons --}}

    {{-- Principals --}}
    @include('reports.summary_report.principals')
    {{-- Principals --}}

    {{-- Channels --}}
    @include('reports.summary_report.channel')
    {{-- Channels --}}

    {{-- Areas --}}
    @include('reports.summary_report.area')
    {{-- Areas--}}
</div>

@endsection

@section('scripts')
    <script>
        const chart = new Chartisan({
            el: '#sales_by_salesperson_chart',
            url: "@chart('sales_by_salesperson_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
            hooks: new ChartisanHooks()
                .colors(['#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF'])
                .datasets([{
                    type: 'pie',
                    radius: ['40%', '80%']
                }, ])
                .axis(false)
                .tooltip()
        });

        const chart2 = new Chartisan({
            el: '#sales_by_principal_chart',
            url: "@chart('sales_by_principal_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
            hooks: new ChartisanHooks()
                .colors(['#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF'])
                .datasets([{
                    type: 'pie',
                    radius: ['40%', '80%']
                }, ])
                .axis(false)
                .tooltip()
        });

        const chart3 = new Chartisan({
            el: '#sales_by_channel_chart',
            url: "@chart('sales_by_channel_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
            hooks: new ChartisanHooks()
                .colors(['#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF'])
                .datasets([{
                    type: 'pie',
                    radius: ['40%', '80%']
                }, ])
                .axis(false)
                .tooltip()
        });

        const chart4 = new Chartisan({
            el: '#sales_by_area_chart',
            url: "@chart('sales_by_area_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
            hooks: new ChartisanHooks()
                .colors(['#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF'])
                .datasets([{
                    type: 'pie',
                    radius: ['40%', '80%']
                }, ])
                .axis(false)
                .tooltip()
        });
    </script>
@endsection