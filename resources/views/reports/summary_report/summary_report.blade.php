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
        <div class="card card-custom bgi-no-repeat gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="font-weight-bold text-muted  font-size-h4">Total Receipts </span>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-0 d-block">
                    {{ $totalCartsCount }}
                </span>
            </div>
        </div>
    </div>
    {{-- Receipts --}}

    {{-- Items --}}
    <div class="col-xl-6">
        <div class="card card-custom bgi-no-repeat gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="font-weight-bold text-muted  font-size-h4">Total Sales by Items </span>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-0 d-block">
                    @money($totalGrossProfitItems ?? 0, 'PHP')
                </span>
            </div>
        </div>
    </div>
    {{-- Items --}}

    {{-- Salespersons --}}
    <div class="col-xl-6">
        <div class="card card-custom gutter-b">
            <div class="card-body">
                <div class="font-weight-bold text-muted  font-size-h4 d-flex justify-content-between mb-4 border-bottom">
                    <span>Total Sales by Salespersons</span>
                    <span>@money($totalGrossProfit ?? 0, 'PHP')</span>
                </div>
                <table class="table table-hover table-responsive-md border-bottom-0 table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <tbody>
                        @foreach ($users as $user)
                        <tr class="d-flex align-items-center justify-content-between">
                            <td class="d-flex align-items-center p-1 border-bottom-0">
                                @if((method_exists($user, 'thumbnails') && $user->thumbnails()->isNotEmpty()))
                                <img src="{{ $user->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center"
                                    style="height: 30px">
                                @else
                                <div class="symbol symbol-30 symbol-light-success">
                                    <div class="symbol-label">
                                        {{ strToUpper(substr($user->name, 0, 3)) }}
                                    </div>
                                </div>
                                @endif
                                <div>
                                    <span
                                        class="font-size-lg text-dark-75 primary font-weight-bolder ml-3">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="p-1 border-bottom-0">
                                <div class=" font-weight-bold text-dark-50 font-size-base">
                                    @money($user->salesperson_gross_profit ?? 0, 'PHP')
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- Salespersons --}}
    @include('reports.summary_report.sales_by_salesperson_chart')

    {{-- Principals --}}
    <div class="col-xl-6">
        <div class="card card-custom gutter-b">
            <div class="card-body">
                <div class="font-weight-bold text-muted  font-size-h4 d-flex justify-content-between mb-4 border-bottom">
                    <span>Total Sales by Principals</span>
                    <span>@money($suppliersTotalSales ?? 0 , 'PHP')</span>
                </div>
                <table class="table table-hover table-responsive-md border-bottom-0 table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <tbody>
                        @foreach ($suppliers as $supplier)
                        <tr class="d-flex align-items-center justify-content-between">
                            <td class="d-flex align-items-center p-1 border-bottom-0">
                                <div class="symbol symbol-30 mr-3 symbol-light-success">
                                    <div class="symbol-label">
                                        {{ strToUpper(substr($supplier->name, 0, 3)) }}
                                    </div>
                                </div>
                                <div>
                                    <span
                                        class="font-size-lg text-dark-75 primary font-weight-bolder">{{ $supplier->name }}</span>
                                </div>
                            </td>
                            <td class="p-1 border-bottom-0">
                                <div class=" font-weight-bold text-dark-50 font-size-base">
                                    @money($supplier->total_sales ?? 0, 'PHP')
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- Principals --}}
    @include('reports.summary_report.sales_by_principal_chart')

    {{-- Channels --}}
    <div class="col-xl-6">
        <div class="card card-custom gutter-b">
            <div class="card-body">
                <div class="font-weight-bold text-muted  font-size-h4 d-flex justify-content-between mb-4 border-bottom">
                    <span>Total Sales by Channels</span>
                    <span>@money($channelsTotalSales ?? 0 , 'PHP')</span>
                </div>
                <table class="table table-hover table-responsive-md border-bottom-0 table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <tbody>
                        @foreach ($customerCategories as $key => $customerCategory)
                        <tr class="d-flex align-items-center justify-content-between">
                            <td class="d-flex align-items-center p-1 border-bottom-0">
                                <div class="symbol symbol-30 mr-3 symbol-light-success">
                                    <div class="symbol-label">
                                        {{ strToUpper(substr( $customerCategory['name'], 0, 3)) }}
                                    </div>
                                </div>
                                <div>
                                    <span
                                        class="font-size-lg text-dark-75 primary font-weight-bolder">{{  $customerCategory['name'] }}</span>
                                </div>
                            </td>
                            <td class="p-1 border-bottom-0">
                                <div class=" font-weight-bold text-dark-50 font-size-base">
                                    @money($customerCategory['sales'] ?? 0, 'PHP')
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- Channels --}}
    @include('reports.summary_report.sales_by_channel_chart')

    {{-- Areas --}}
    <div class="col-xl-6">
        <div class="card card-custom gutter-b">
            <div class="card-body">
                <div class="font-weight-bold text-muted  font-size-h4 d-flex justify-content-between mb-4 border-bottom">
                    <span>Total Sales by Areas</span>
                    <span>@money($areasTotalSales ?? 0 , 'PHP')</span>
                </div>
                <table class="table table-hover table-responsive-md border-bottom-0 table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <tbody>
                        @foreach ($municipalities as $key => $municipality)
                        <tr class="d-flex align-items-center justify-content-between">
                            <td class="d-flex align-items-center p-1 border-bottom-0">
                                <i class="fa fa-genderless text-primary icon-xl mr-2"></i>
                                <div>
                                    <span
                                        class="font-size-lg text-dark-75 primary font-weight-bolder">{{  $municipality['name'] }}</span>
                                </div>
                            </td>
                            <td class="p-1 border-bottom-0">
                                <div class=" font-weight-bold text-dark-50 font-size-base">
                                    @money($municipality['sales'] ?? 0, 'PHP')
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- Areas--}}
    @include('reports.summary_report.sales_by_area_chart')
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