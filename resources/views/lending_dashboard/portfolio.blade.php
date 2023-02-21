@extends('layouts.admin')

@section('title', 'Dashboard')
@section('showDateFilterWithYear', true)
@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">
            Portfolio
        </a>
    </li>
@endsection
@section('content')
<div class="row mb-5">
    <div class="col-xl-4">
      <div class="card card-custom card-stretch gutter-b">
        <div class="card-body">
          <div class="text-center text-black-200 font-size-h4 font-weight-bold">Total Loan Release</div>
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div>
                <span class="font-weight-bold text-gray-500 text-xl">Total -</span>
                <span class="font-weight-bold text-blue-500  text-xl">@money($totalLoanReleases ?? 0, 'PHP')</span>
              </div>
            </div>
            <div class="d-flex align-items-center">
              <i class="flaticon2-graphic text-warning icon-3x"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  
    <div class="col-xl-4">
      <div class="card card-custom card-stretch gutter-b">
        <div class="card-body">
          <div class=" text-center text-black-200 font-size-h4 font-weight-bold">Loan Collection</div>
          <div class="d-flex justify-content-between">
            <div>
              <div>
                <span class="font-weight-bold text-gray-500 text-xl">Total -</span>
                <span class="font-weight-bold text-blue-500 text-xl">@money($totalCollected ?? 0, 'PHP')</span>
              </div>
              <div>
                <span class="font-weight-bold text-gray-500 text-xl">Principal -</span>
                <span class="font-weight-bold text-blue-500 text-xl">@money($totalPrincipalAmount ?? 0, 'PHP')</span>
              </div>
              <div>
                <span class="font-weight-bold text-gray-500 text-xl">Interest -</span>
                <span class="font-weight-bold text-blue-500 text-xl">@money($totalInterestAmount ?? 0, 'PHP')</span>
              </div>
              <div>
                <span class="font-weight-bold text-gray-500 text-xl">Processing Fee -</span>
                <span class="font-weight-bold text-blue-500 text-xl">@money($totalProcessingFee ?? 0, 'PHP')</span>
              </div>
              <div>
                <span class="font-weight-bold text-gray-500 text-xl">Penalty -</span>
                <span class="font-weight-bold text-blue-500 text-xl">@money($totalPenaltyCollected ?? 0, 'PHP')</span>
              </div>
              <div>
                <span class="font-weight-bold text-gray-500 text-xl">Vat -</span>
                <span class="font-weight-bold text-blue-500 text-xl">@money($totalVatAmount ?? 0, 'PHP')</span>
              </div>
            </div>
            <div class="d-flex align-items-center">
              <i class="flaticon-notepad text-primary icon-3x"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  
    <div class="col-xl-4">
      <div class="card card-custom card-stretch gutter-b">
        <div class="card-body">
          <div class="text-center text-black-200 font-size-h4 font-weight-bold">Loan Receivables</div>
          <div class="d-flex justify-content-between">
            <div>
                <div>
                  <span class="font-weight-bold text-gray-500 text-xl">Total -</span>
                  <span class="font-weight-bold text-blue-500 text-xl">@money($totalReceivables ?? 0, 'PHP')</span>
                </div>
                <div>
                  <span class="font-weight-bold text-gray-500 text-xl">Principal -</span>
                  <span class="font-weight-bold text-blue-500 text-xl">@money($principalOutstandingOpenLoans ?? 0, 'PHP')</span>
                </div>
                <div>
                  <span class="font-weight-bold text-gray-500 text-xl">Interest -</span>
                  <span class="font-weight-bold text-blue-500 text-xl">@money($interestOutstandingOpenLoans ?? 0, 'PHP')</span>
                </div>
                <div>
                  <span class="font-weight-bold text-gray-500 text-xl">Penalty -</span>
                  <span class="font-weight-bold text-blue-500 text-xl">@money($totalPenalty ?? 0, 'PHP')</span>
                </div>
                <div>
                  <span class="font-weight-bold text-gray-500 text-xl">Vat -</span>
                  <span class="font-weight-bold text-blue-500 text-xl">@money($totalVatOpenLoans ?? 0, 'PHP')</span>
                </div>
              </div>
            <div class="d-flex align-items-center">
              <i class="flaticon-notepad text-success icon-3x"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>
  
  <div class="row">
    <div class="col-xl-12">
        <div class="card card-stretch gutter-b">
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Loans Released This Month vs Last Month</span>
                </h3>
            </div>
            <div class="px-1">
                <div id="loan_released_comparison_chart" style="height: 300px; width:auto;"></div>
            </div>
        </div>
    </div>
  </div>
@endsection

@push('scripts')
    <script>
    const chart5 = new Chartisan({
        el: '#loan_released_comparison_chart',
        url: "@chart('loan_released_comparison_chart')",
        hooks: new ChartisanHooks()
            .colors(['#A2CFF6', '#09375F'])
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
                            color: 'rgba(9,55,95, .9)'
                        }, {
                            offset: 1,
                            color: 'rgba(9,55,95, .9)'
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