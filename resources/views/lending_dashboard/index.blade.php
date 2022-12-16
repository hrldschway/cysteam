@extends('layouts.admin')

@section('title', 'Dashboard')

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
        <div class=" text-center text-black-50 font-size-h6 font-weight-bold">Collection</div>
        <div class="d-flex justify-content-between">
          <div>
            <div>
              <span class="font-weight-bold text-xl">@money($totalLoanDeductions ?? 0, 'PHP')</span>
              <span class="font-weight-bold text-xl">- Total</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl">@money($totalLoanDeductionThisYear ?? 0, 'PHP')</span>
              <span class="font-weight-bold text-xl">- This Year</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl">@money($totalLoanDeductionThisMonth ?? 0, 'PHP')</span>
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
              <span class="font-weight-bold text-xl">@money('0' ?? 0, 'PHP')</span>
              <span class="font-weight-bold text-xl">- This Year</span>
            </div>
            <div>
              <span class="font-weight-bold text-xl"> @money('0' ?? 0, 'PHP')</span>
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

@endsection
@push('scripts')
    <script>
        const chart3 = new Chartisan({
        el: '#loans_release_chart',
        url: "@chart('loans_release_chart')",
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