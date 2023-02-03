@extends('layouts.admin')

@section('title', 'Dashboard')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.show', $salesperson->id) }}" class="text-muted">{{ $salesperson->user->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Dashboard</span>
    </li>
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
                "&startTime={{ request()->startTime }}&endTime={{ request()->endTime }}" + "{{ request()->salesperson }}",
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
    </script>
@endpush
