@extends('layouts.admin')

@section('title', 'Dashboard')

@section('breadcrumb-items')
    @if(!auth()->user()->hasExactRoles('Agent'))
        <li class="breadcrumb-item">
            <a href="{{ route('salespersons.index') }}" class="text-muted">Overview</a>
        </li>
    @endif
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.dashboard', $salesperson->id) }}" class="text-muted">{{ $salesperson->user->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Dashboard</span>
    </li>
@section('showDateFilter', true)
@endsection

@section('content')
<div class="col-xl-12 d-flex px-0">
    <div class="col-xl-8 pl-0">
        <div class="row">
            <div class="col-xl-12">
                <div class="card card-custom card-stretch p-5 gutter-b">
                    <h5>Sales Summary</h5>
                    <div class="row d-flex justify-content-center">
                        <div class="col-xl-12">
                            <div class="card-body p-0">
                                <div class="pl-10 pt-10" id="sales_by_salesperson" style="height: 400px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 d-flex flex-col flex-row-fluid pr-0">
        <div class="card card-custom bgi-no-repeat mb-6" 
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <div class="d-flex flex-col mb-3">
                    <span class="text-dark-75 text-xl font-weight-bolder">
                        @money($currentMonthSales ?? 0, 'PHP') 
                    </span>
                    <span class="text-muted font-weight-bold font-size-sm">
                        {{ date('F', strtotime($currentMonth)) }}
                    </span>
                </div>
                <div class="d-flex flex-col mb-3">
                    <span class="text-dark-75 text-xl font-weight-bolder">
                        @money($lastMonthSales ?? 0, 'PHP')
                    </span>
                    <span class="text-muted font-weight-bold font-size-sm">
                        {{ date('F', strtotime($lastMonth)) }}
                    </span>
                </div>
                <div class="d-flex flex-col mb-3">
                    <span class="text-dark-75 text-xl font-weight-bolder">
                        @money($last2MonthsSales ?? 0, 'PHP')
                    </span>
                    <span class="text-muted font-weight-bold font-size-sm">
                        {{ date('F', strtotime($last2Month)) }}
                    </span>
                </div>
                <div class="d-flex flex-col mb-3">
                    <span class="text-dark-75 text-xl font-weight-bolder">
                        @money($last3MonthsSales ?? 0, 'PHP')
                    </span>
                    <span class="text-muted font-weight-bold font-size-sm">
                        {{ date('F', strtotime($last3Month)) }}
                    </span>
                </div>
            </div>
        </div>
        <div class="card card-custom bgi-no-repeat mb-6" 
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <h4 class="text-dark-75 font-weight-bolder">Mode of Payment Sales</h4>
                @if($paymentTypes->isNotEmpty())
                    @foreach ($paymentTypes as $paymentType)
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-dark-50 text-lg font-weight-bold">
                                {{ $paymentType->payment_type }}
                            </span>
                            <span class="text-dark-75 text-lg font-weight-bolder">
                                @money($paymentType->total_sales ?? 0, 'PHP')
                            </span>
                        </div>
                    @endforeach
                @else
                    <div class="w-100 d-flex justify-content-between mt-5">
                        <span class="w-100 text-muted text-center">
                            No results found.
                        </span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
<div class="row mb-5">
    <div class="col-xl-6">
        <div class="card">
            <div class="pt-3 px-5 border-0 d-flex justify-content-between align-items-center">
                <h5 class="mt-2">
                    <span class="font-weight-bolder text-dark">Popular Items</span>
                </h5>
                <a href="{{ route('salespersons.viewAllItems', ['filter' => request()->filter, 'start' => request()->start,
                    'end' => request()->end, 'orderBy' => 'desc', $salesperson->id]) }}" class="text-success">
                    View All Items
                </a>
            </div>
            <div class="px-2">
                <table class="table border-bottom-0">
                    <tbody>
                        <thead>
                            <th>Rank</th>
                            <th>Item</th>
                            <th class="text-center">Quantity</th>
                        </thead>
                        @foreach ($popularItems as $popularItem)
                        <tr>
                            <td class="mr-2 border-top-0">
                                {{ $popularItem->number }}
                            </td>
                            <td class="mr-2 border-top-0">
                                <span class="text-md text-dark-75">{{ $popularItem->name }}</span>
                            </td>
        
                            <td class="d-flex align-items-center justify-content-center label label-light label-inline font-weight-bold text-dark-50 font-size-h6 mt-2 border-top-0">
                                <span> {{ number_format($popularItem->quantity) }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
        
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card">
            <div class="pt-3 px-5 border-0 d-flex justify-content-between align-items-center">
                <h5 class="mt-2">
                    <span class="font-weight-bolder text-dark">Unpopular Items</span>
                </h5>
                <a href="{{ route('salespersons.viewAllItems', ['filter' => request()->filter, 'start' => request()->start,
                    'end' => request()->end, 'orderBy' => 'asc', $salesperson->id]) }}" class="text-success">
                    View All Items
                </a>
            </div>
            <div class="px-2">
                <table class="table border-bottom-0">
                    <tbody>
                        <thead>
                            <th>Rank</th>
                            <th>Item</th>
                            <th class="text-center">Quantity</th>
                        </thead>
                        @foreach ($unpopularItems as $unpopularItem)
                        <tr>
                            <td class="mr-2 border-top-0">
                                {{ $unpopularItem->number }}
                            </td>
                            <td class="mr-2 border-top-0">
                                <span class="text-md text-dark-75">{{ $unpopularItem->name }}</span>
                            </td>
        
                            <td class="d-flex align-items-center justify-content-center label label-light label-inline font-weight-bold text-dark-50 font-size-h6 mt-2 border-top-0">
                                <span> {{ number_format($unpopularItem->quantity) }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        const chart = new Chartisan({
            el: '#sales_by_salesperson',
            url: "@chart('sales_by_salesperson')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}" + 
            "&startTime={{ request()->startTime }}&endTime={{ request()->endTime }}" + "&salespersonId={{ $salesperson->id }}",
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
                ])
                .axis(true)
                .tooltip()
                .legend()
        });
    </script>
@endpush
