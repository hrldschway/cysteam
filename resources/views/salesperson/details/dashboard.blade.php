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
<div class="col-xl-12 d-flex">
    <div class="col-xl-8">
        <div class="row">
            <div class="col-xl-12">
                <div class="card card-custom card-stretch gutter-b p-5">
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
