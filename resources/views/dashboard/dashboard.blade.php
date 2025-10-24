@extends('layouts.admin', ["disabledContentWrapper" => 1])

@section('title', 'Dashboard')

@section('showDateFilter', true)

@section('content')
<div class="col-xl-12 d-flex">
    <div class="col-xl-8">
        <div class="row">
            <div class="col-xl-12">
                <div class="card card-custom card-stretch gutter-b p-5">
                    <h5>Sales Summary</h5>
                    <div class="row">
                        <div class="col-xl-3">
                            @include('dashboard.stats')
                        </div>
                
                        <div class="col-xl-9">
                            <div class="dropdown dropdown-inline d-flex justify-content-end">
                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="ki ki-bold-more-ver"></i>
                                </a>
            
                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                                    <ul class="navi navi-hover">
                                        <li class="navi-item">
                                            <a href="{{ route('dashboard.cartItems', [
                                                'filter' => request()->filter,
                                                'start' => request()->start,
                                                'end' => request()->end
                                                ]) }}" class="navi-link">
                                                <span class="navi-icon"><i class="la la-eye"></i></span>
                                                <span class="navi-text">View Details</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div id="sales_chart" style="height: 400px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('dashboard.monthly_comparison')

        <div class="row">
            <div class="col-xl-12">
                <div class="card card-stretch gutter-b">
                    <div class="card-header align-items-center border-0 mt-4">
                        <h3 class="align-items-start flex-column">
                            <span class="font-weight-bolder text-dark">Sales by Payment Method</span>
                        </h3>
                    </div>
                    <div class="px-1">
                        <div id="sales_by_payment_method" style="height: 300px; width:auto;"></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-12">
                <div class="card card-stretch gutter-b">
                    <div class="card-header align-items-center border-0 mt-4">
                        <h3 class="align-items-start flex-column">
                            <span class="font-weight-bolder text-dark">Sales by Category Chart</span>
                        </h3>
                    </div>
                    <div class="px-1">
                        <div id="category_chart" style="height: 300px; width:auto;"></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-12">
                <div class="card card-stretch gutter-b">
                    <div class="card-header align-items-center border-0 mt-4">
                        <h3 class="align-items-start flex-column">
                            <span class="font-weight-bolder text-dark">Sales by Item Type</span>
                        </h3>
                    </div>
                    <div class="px-1">
                        <div id="sales_by_item_type" style="height: 300px; width:auto;"></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-12">
                <div class="card card-custom card-stretch gutter-b">
                    <div class="card-header align-items-center border-0 mt-4">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="font-weight-bolder text-dark">Sales by Section Chart</span>
                            <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                        </h3>
                    </div>
                    <div class="card-body pt-2">
                        <div id="section_chart" style="height: 300px;"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-xl-12">
                <div class="card card-custom card-stretch gutter-b">
                    <div class="card-header align-items-center border-0 mt-4">
                            <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Sales by Brand Chart</span>
                                    <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                            </h3>
                    </div>
                    <div class="card-body pt-2">
                            <div id="brand_chart" style="height: 300px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12">
                @include('dashboard.top_selling')
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        @include('dashboard.todays_statistic')
        @include('dashboard.this_month')
		@include('dashboard.profit_loss')

        {{-- <div class="row">
            <div class="col-xl-12">
                <h3 class="align-items-start flex-column">
                    <span class="font-size-h5 font-weight-bold text-dark">Sales This Month vs Last Month</span>
                 </h3>
                <div class="card card-custom card-stretch gutter-b">
                    <div class="card-body">
                        <div id="sales_comparison_chart" style="height: 300px;"></div>
                    </div>
                </div>
            </div>
        </div> --}}

        @if(env("FRANCHISE"))
        <div class="row">
            <div class="col-xl-12">
                <h3 class="align-items-start flex-column">
                    <span class="font-size-h5 font-weight-bold text-dark">Partnership Share</span>
                 </h3>
                <div class="card card-custom card-stretch gutter-b">
                    <div class="card-body">
                        <div id="company_share_chart" style="height: 300px;"></div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
    <script>
    const chart = new Chartisan({
        el: '#sales_chart',
        url: "@chart('sales_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}" + 
            "&startTime={{ request()->startTime }}&endTime={{ request()->endTime }}",
        hooks: new ChartisanHooks()
            .colors(['#34eb59', '#ff6961'])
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
                            color: 'rgba(255, 105, 97, .9)'
                        }, {
                            offset: 1,
                            color: 'rgba(255, 105, 97, .9)'
                        }])
                    }
                },
            ])
            .axis(true)
            .tooltip()
            .legend()
    });

    const chart1 = new Chartisan({
        el: '#category_chart',
        url: "@chart('category_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#ABDEE6', '#CBAACB', '#FFFFB5', '#FFCCB6', '#F3B0C3', '#C6DBDA', '#FED7C3', '#F6EAC2', '#ECD5E3', '#FF968A', '#FFAEA5', '#FFC5BF', '#FFD8BE', '#FFC8A2', '#D4F0F0', '#8FCACA', '#CCE2CB', '#B6CFB6', '#97C1A9',
            '#FCB9AA', '#FFDBCC', '#ECEAE4', '#A2E1DB', '#55CBCD'])
            .datasets([{
                type: 'pie',
                radius: ['40%', '80%']
            }, ])
            .axis(false)
            .tooltip()
    });

    const chart2 = new Chartisan({
        el: '#section_chart',
        url: "@chart('section_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#55CBCD', '#A2E1DB', '#ECEAE4', '#FFDBCC', '#FCB9AA', '#D4F0F0', '#8FCACA', '#CCE2CB', '#B6CFB6', '#97C1A9', '#FFC8A2', '#ABDEE6', '#CBAACB', '#FFFFB5', '#FFCCB6', '#F3B0C3', '#C6DBDA', '#FED7C3', '#F6EAC2', '#ECD5E3', '#FF968A', '#FFAEA5', '#FFC5BF', '#FFD8BE'])
            .datasets([{
                type: 'pie',
                radius: ['40%', '80%']
            }, ])
            .axis(false)
            .tooltip()
    });

    const chart3 = new Chartisan({
        el: '#brand_chart',
        url: "@chart('brand_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF', '#ABDEE6', '#CBAACB', '#FFFFB5', '#FFCCB6', '#F3B0C3', '#C6DBDA', '#FED7C3', '#F6EAC2', '#ECD5E3', '#FF968A', '#FFAEA5', '#FFC5BF', '#FFD8BE'])
            .datasets([{
                type: 'pie',
                radius: ['40%', '80%']
            }, ])
            .axis(false)
            .tooltip()
    });

    const chart6 = new Chartisan({
        el: '#sales_by_payment_method',
        url: "@chart('sales_by_payment_method')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#ABDEE6', '#CBAACB', '#FFFFB5', '#FFCCB6', '#F3B0C3', '#C6DBDA', '#FED7C3', '#F6EAC2', '#ECD5E3', '#FF968A', '#FFAEA5', '#FFC5BF', '#FFD8BE', '#FFC8A2', '#D4F0F0', '#8FCACA', '#CCE2CB', '#B6CFB6', '#97C1A9',
            '#FCB9AA', '#FFDBCC', '#ECEAE4', '#A2E1DB', '#55CBCD'])
            .datasets([{
                type: 'pie',
                radius: ['20%', '80%'],
                center: ['50%', '50%'],
                roseType: 'area',
                itemStyle: {
                    borderRadius: 8
                },
            }, ])
            .axis(false)
            .tooltip()
    });

    const chart7 = new Chartisan({
        el: '#sales_by_item_type',
        url: "@chart('sales_by_item_type')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF', '#ABDEE6', '#CBAACB', '#FFFFB5', '#FFCCB6', '#F3B0C3', '#C6DBDA', '#FED7C3', '#F6EAC2', '#ECD5E3', '#FF968A', '#FFAEA5', '#FFC5BF', '#FFD8BE'])
            .datasets([{
                type: 'pie',
                radius: ['1%', '80%'],
                center: ['50%', '50%'],
                roseType: 'radius',
                itemStyle: {
                    borderRadius: 8
                },
            }, ])
            .axis(false)
            .tooltip()
    });
    
	@if(env("FRANCHISE"))
    const chart5 = new Chartisan({
        el: '#company_share_chart',
        url: "@chart('company_share_chart')",
        hooks: new ChartisanHooks()
            .colors(['#ABDEE6', '#FED7C3'])
            .datasets([{
                type: 'pie',
                radius: ['40%', '80%']
            }, ])
            .axis(false)
            .tooltip()
    });
	@endIf

    const monthlyComparisonChart = new Chartisan({
        el: '#monthly_year_comparison_chart',
        url: "@chart('monthly_year_comparison')",
        hooks: new ChartisanHooks()
            .colors(['#3699FF', '#1BC5BD'])
            .datasets([
                {
                    type: 'bar',
                    barWidth: '40%',
                    itemStyle: {
                        borderRadius: [4, 4, 0, 0]
                    }
                },
                {
                    type: 'line',
                    smooth: true,
                    lineStyle: { width: 3 },
                    symbolSize: 8,
                    itemStyle: {
                        borderWidth: 2
                    }
                }
            ])
            .axis(true)
            .tooltip()
            .legend({ bottom: 10 })
    });

    
    </script>
@endsection
