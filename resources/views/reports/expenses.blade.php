@extends('layouts.admin')

@section('title', 'Expenses')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection
@section('showDateFilter', true)

@section('content')
<div class="row">
        <div class="col-xl-6">
            <div class="card card-custom card-stretch gutter-b">
                <div class="card-header align-items-center border-0 mt-4">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="font-weight-bolder text-dark">Expense Type</span>
                        <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                    </h3>
                </div>
                <div class="card-body pt-2">
                    <div id="expenses_report_chart" style="height: 280px;"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                        @money($totalExpenses ?? 0, 'PHP')
                    </span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Expenses
                    </span>
                </div>
            </div>
        </div>
</div>

@endsection

@push('scripts')
    <script>
        const chart = new Chartisan({
            el: '#expenses_report_chart',
            url: "@chart('expenses_report_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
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
@endpush