@extends('layouts.admin')

@section('title', 'Dashboard')
@section('showDateFilterWithYear', true)
@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">
            Detailed View
        </a>
    </li>
@endsection
@section('content')
<div class="row mb-5">
  <div class="col-xl-3">
    <div class="card card-custom card-stretch">
      <div class="card-body">
        <div class="text-center text-black-50 font-size-h6 font-weight-bold">Principal Released</div>
        <div class="d-flex justify-content-between">
          <div>
            <div>
              <span class="font-weight-bold text-xl">@money($totalLoans ?? 0, 'PHP')</span>
              <span class="font-weight-bold text-xl">- Total</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl">@money($totalLoansThisYear ?? 0, 'PHP')</span>
              <span class="font-weight-bold text-xl">- This Year</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl">@money($totalLoansThisMonth ?? 0, 'PHP')</span>
              <span class="font-weight-bold text-xl">- This Month</span>
            </div>
          </div>
          <div class="d-flex align-items-center">
            <i class="flaticon2-graphic text-warning icon-3x"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3">
    <div class="card card-custom card-stretch">
      <div class="card-body">
        <div class=" text-center text-black-50 font-size-h6 font-weight-bold">Interest</div>
        <div class="d-flex justify-content-between">
          <div>
            <div>
              <span class="font-weight-bold text-xl">@money($totalInterest ?? 0, 'PHP')</span>
              <span class="font-weight-bold text-xl">- Total</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl">@money($totalInterestThisYear ?? 0, 'PHP')</span>
              <span class="font-weight-bold text-xl">- This Year</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl">@money($totalInterestThisMonth ?? 0, 'PHP')</span>
              <span class="font-weight-bold text-xl">- This Month</span>
            </div>
          </div>
          <div class="d-flex align-items-center">
            <i class="flaticon-notepad text-primary icon-3x"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3">
    <div class="card card-custom card-stretch">
      <div class="card-body">
        <div class="text-center text-black-50 font-size-h4 font-weight-bold">Loan Processing Fee</div>
        <div class="d-flex justify-content-between">
          <div>
            <div>
              <span class="font-weight-bold text-xl">@money($totalLoanProcessingFeeThisYear ?? 0, 'PHP')</span>
              <span class="font-weight-bold text-xl">-This Year</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl">@money($totalLoanProcessingFeeThisMonth ?? 0, 'PHP')</span>
              <span class="font-weight-bold text-xl">-This Month</span>
            </div>
          </div>
          <div class="d-flex align-items-center">
            <i class="flaticon-notepad text-success icon-3x"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3">
    <div class="card card-custom card-stretch">
      <div class="card-body">
        <div class=" text-center text-black-50 font-size-h6 font-weight-bold">Penalty</div>
        <div class="d-flex justify-content-between">
          <div>
            <div>
              <span class="font-weight-bold text-xl">@money($penaltyThisYear?? 0, 'PHP')</span>
              <span class="font-weight-bold text-xl">- This Year</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl"> @money($penaltyThisMonth ?? 0, 'PHP')</span>
              <span class="font-weight-bold text-xl">- This Month</span>
            </div>
          </div>
          <div class="d-flex align-items-center">
            <i class="flaticon-notepad text-primary icon-3x"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@include('lending_dashboard.statistics')
<div class="row">
  <div class="col-xl-12">
      <div class="card card-stretch gutter-b">
          <div class="card-header align-items-center border-0 mt-4">
              <h3 class="align-items-start flex-column">
                  <span class="font-weight-bolder text-dark">Loans Released</span>
              </h3>
          </div>
          <div class="px-1">
              <div id="loans_release_chart" style="height: 300px; width:auto;"></div>
          </div>
      </div>
  </div>
</div>

<div class="row">
  <div class="col-xl-12">
      <div class="card card-stretch gutter-b">
          <div class="card-header align-items-center border-0 mt-4">
              <h3 class="align-items-start flex-column">
                  <span class="font-weight-bolder text-dark">Loan Collection</span>
              </h3>
          </div>
          <div class="px-1">
              <div id="loan_collection_chart" style="height: 300px; width:auto;"></div>
          </div>
      </div>
  </div>
</div>

<div class="row">
  <div class="col-xl-12">
      <div class="card card-stretch gutter-b">
          <div class="card-header align-items-center border-0 mt-4">
              <h3 class="align-items-start flex-column">
                  <span class="font-weight-bolder text-dark">Loan Collections vs Loans Released</span>
              </h3>
          </div>
          <div class="px-1">
              <div id="loan_released_vs_collections_chart" style="height: 300px; width:auto;"></div>
          </div>
      </div>
  </div>
</div>

<div class="row">
  <div class="col-xl-12">
      <div class="card card-stretch gutter-b">
          <div class="card-header align-items-center border-0 mt-4">
              <h3 class="align-items-start flex-column">
                  <span class="font-weight-bolder text-dark">Loan Penalty</span>
              </h3>
          </div>
          <div class="px-1">
              <div id="loan_penalty_chart" style="height: 300px; width:auto;"></div>
          </div>
      </div>
  </div>
</div>

@endsection
@push('scripts')
    <script>
        const chart = new Chartisan({
        el: '#loans_release_chart',
        url: "@chart('loans_release_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#1BC5BD'])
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
                            color: 'rgba(201,247,245, .9)'
                        }, {
                            offset: 1,
                            color: 'rgba(201,247,245, .9)'
                        }])
                    }
                },
            ])
            .axis(true)
            .tooltip()
            .legend()
    });

    const chart1 = new Chartisan({
        el: '#loan_released_vs_collections_chart',
        url: "@chart('loan_released_vs_collections_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#008CA0', '#FF7F00'])
            .datasets([
                {
                type: 'bar',
                smooth: false,
                lineStyle: { width: 2 },
                symbolSize: 7,
                animationEasing: 'cubicInOut',
                areaStyle: {
                        opacity: 0.8,
                        color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                            offset: 0,
                            color: 'rgba(0,140,160, .5)'
                        }, {
                            offset: 1,
                            color: 'rgba(0,140,160, .5)'
                        }])
                    }
                },
                {
                type: 'bar',
                smooth: false,
                lineStyle: { width: 2 },
                symbolSize: 7,
                animationEasing: 'cubicInOut',
                areaStyle: {
                        opacity: 0.8,
                        color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                            offset: 0,
                            color: 'rgba(255,127,0, .9)'
                        }, {
                            offset: 1,
                            color: 'rgba(255,127,0, .9)'
                        }])
                    }
                },
            ])
            .axis(true)
            .tooltip()
            .legend()
    });

    const chart3 = new Chartisan({
        el: '#loan_collection_chart',
        url: "@chart('loan_collection_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#008DA0'])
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
                            color: 'rgba(0,141,160, .9)'
                        }, {
                            offset: 1,
                            color: 'rgba(0,141,160, .9)'
                        }])
                    }
                },
            ])
            .axis(true)
            .tooltip()
            .legend()
    });

    const chart4 = new Chartisan({
        el: '#loan_penalty_chart',
        url: "@chart('loan_penalty_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#008DA0'])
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
                            color: 'rgba(0,141,160, .9)'
                        }, {
                            offset: 1,
                            color: 'rgba(0,141,160, .9)'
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