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
  <div class="col-12">
    <div class="col-12">
      <div class="card card-custom gutter-b">
        <!--begin::Body-->
        <div class="card-body px-8 py-5 d-flex align-items-center rounded-md bg-primary justify-content-between flex-wrap">
          <div class="mr-2">
            <span class="font-weight-bolder font-size-h2 mb-0 text-white">@money($totalLoanReleases ?? 0, 'PHP')</span>
            <div class="text-white font-size-md font-weight-bold">Total Loan Release</div>
          </div>
          <a href="#" class="btn btn-warning font-weight-bold">View Released Loans</a>
        </div>
        <!--end::Body-->
      </div>
    </div>
  </div>
  <div class="col-12 d-flex">
    <div class="col-lg-6">
      <div class="card card-custom bg-gray-100 card-stretch gutter-b">
        <div class="card-header border-0 bg-success py-5">
          <h3 class="card-title font-weight-bolder text-white">Collections</h3>
        </div>
        <div class="card-body p-0 position-relative overflow-hidden">
          <div class="card-rounded-bottom bg-success" style="height: 40px; min-height: 40px;"></div>
          <div class="card-spacer mt-n20">

            <div class="row m-0">
              <div class="col-12 d-flex flex-col align-items-center bg-light-primary px-6 py-5 rounded-lg mr-5 mb-5">
                <span class="text-primary font-weight-bolder text-xl">@money($totalPrincipalAmount ?? 0, 'PHP')</span>
                <a href="{{ route('lendingDashboards.loanCollectionDetails', ['selectedFilter' => 'principal', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank" class="text-primary font-weight-bold text-md">Principal</a>
              </div>
            </div>

            <div class="row m-0">
              <div class="col d-flex flex-col align-items-center bg-light-warning px-6 py-5 rounded-lg mr-5 mb-5">
                <span class="text-warning font-weight-bolder text-lg">@money($totalInterestAmount ?? 0, 'PHP')</span>
                <a href="{{ route('lendingDashboards.loanCollectionDetails', ['selectedFilter' => 'interest', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank" class="text-warning font-weight-bold text-md">Interest</a>
              </div>
              <div class="col d-flex flex-col align-items-center bg-light-success px-6 py-5 rounded-lg mb-5">
                <span class="text-success font-weight-bolder text-lg">@money($totalProcessingFee ?? 0, 'PHP')</span>
                <span class="text-success font-weight-bold text-md">Processing Fee</span>
              </div>
            </div>

            <div class="row m-0">
              <div class="col d-flex flex-col align-items-center bg-light-secondary px-6 py-5 rounded-lg mr-5 mb-5">
                <span class="text-secondary font-weight-bolder text-lg">@money($totalPenaltyCollected ?? 0, 'PHP')</span>
                <a href="{{ route('lendingDashboards.loanCollectionDetails', ['selectedFilter' => 'penalty', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank" class="text-secondary font-weight-bold text-md">Penalty</a>
              </div>
              <div class="col d-flex flex-col align-items-center bg-light-info px-6 py-5 rounded-lg mb-5">
                <span class="text-info font-weight-bolder text-lg">@money($totalVatAmount ?? 0, 'PHP')</span>
                <a href="{{ route('lendingDashboards.loanCollectionDetails', ['selectedFilter' => 'vat', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank" class="text-info font-weight-bold text-md">VAT</a>
              </div>
            </div>

            <div class="row m-0">
              <div class="col-12 d-flex flex-col align-items-center bg-light-danger px-6 py-5 rounded-lg mr-5">
                <span class="text-danger font-weight-bolder text-xl">@money($totalCollected ?? 0, 'PHP')</span>
                <a href="{{ route('lendingDashboards.loanCollectionDetails', ['selectedFilter' => 'All', 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" target="_blank" class="text-danger font-weight-bold text-md">Total</a>
              </div>
            </div>
          </div>
        <div class="resize-triggers"><div class="expand-trigger"><div style="width: 506px; height: 448px;"></div></div><div class="contract-trigger"></div></div></div>
      </div>
    </div>
    
    <div class="col-lg-6">
      <div class="card card-custom bg-gray-100 card-stretch gutter-b">
        <div class="card-header border-0 bg-danger py-5">
          <h3 class="card-title font-weight-bolder text-white">Receivables</h3>
        </div>
        <div class="card-body p-0 position-relative overflow-hidden">
          <div class="card-rounded-bottom bg-danger" style="height: 40px; min-height: 40px;"></div>
          <div class="card-spacer mt-n20">

            <div class="row m-0">
              <div class="col d-flex flex-col align-items-center bg-light-warning px-6 py-5 rounded-lg mr-5 mb-5">
                <span class="text-warning font-weight-bolder text-lg">@money($principalOutstandingOpenLoans ?? 0, 'PHP')</span>
                <a href="{{ route('lendingDashboards.loanReceivables', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end ]) }}" class="text-warning font-weight-bold text-md">Principal</a>
              </div>
              <div class="col d-flex flex-col align-items-center bg-light-success px-6 py-5 rounded-lg mb-5">
                <span class="text-success font-weight-bolder text-lg">@money($interestOutstandingOpenLoans ?? 0, 'PHP')</span>
                <a href="{{ route('lendingDashboards.loanReceivables', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" class="text-success font-weight-bold text-md">Interest</a>
              </div>
            </div>

            <div class="row m-0">
              <div class="col d-flex flex-col align-items-center bg-light-secondary px-6 py-5 rounded-lg mr-5 mb-5">
                <span class="text-secondary font-weight-bolder text-lg">@money($totalPenalty ?? 0, 'PHP')</span>
                <a href="#" class="text-secondary font-weight-bold text-md">Penalty</a>
              </div>
              <div class="col d-flex flex-col align-items-center bg-light-info px-6 py-5 rounded-lg mb-5">
                <span class="text-info font-weight-bolder text-lg">@money($totalVatOpenLoans ?? 0, 'PHP')</span>
                <a href="{{ route('lendingDashboards.loanReceivables', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" class="text-info font-weight-bold text-md">VAT</a>
              </div>
            </div>

            <div class="row m-0">
              <div class="col-12 d-flex flex-col align-items-center bg-light-danger px-6 py-5 rounded-lg mr-5">
                <span class="text-danger font-weight-bolder text-xl">@money($totalReceivables ?? 0, 'PHP')</span>
                <a href="{{ route('lendingDashboards.loanReceivables', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" class="text-danger font-weight-bold text-md">Total</a>
              </div>
            </div>
          </div>
        <div class="resize-triggers"><div class="expand-trigger"><div style="width: 506px; height: 448px;"></div></div><div class="contract-trigger"></div></div></div>
      </div>
    </div>
  </div>
</div>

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
  <div class="col-xl-6">
      <div class="card card-stretch gutter-b">
          <div class="card-header align-items-center border-0 mt-4">
              <h3 class="align-items-start flex-column">
                  <span class="font-weight-bolder text-dark">Principal Collection</span>
              </h3>
          </div>
          <div class="px-1">
              <div id="principal_collection_chart" style="height: 300px; width:auto;"></div>
          </div>
      </div>
  </div>

  <div class="col-xl-6">
    <div class="card card-stretch gutter-b">
        <div class="card-header align-items-center border-0 mt-4">
            <h3 class="align-items-start flex-column">
                <span class="font-weight-bolder text-dark">Interest Collection</span>
            </h3>
        </div>
        <div class="px-1">
            <div id="interest_collection_chart" style="height: 300px; width:auto;"></div>
        </div>
    </div>
</div>
</div>

<div class="row">
  <div class="col-xl-6">
      <div class="card card-stretch gutter-b">
          <div class="card-header align-items-center border-0 mt-4">
              <h3 class="align-items-start flex-column">
                  <span class="font-weight-bolder text-dark">Vat Collection</span>
              </h3>
          </div>
          <div class="px-1">
              <div id="vat_collection_chart" style="height: 300px; width:auto;"></div>
          </div>
      </div>
  </div>
  <div class="col-xl-6">
    <div class="card card-stretch gutter-b">
        <div class="card-header align-items-center border-0 mt-4">
            <h3 class="align-items-start flex-column">
                <span class="font-weight-bolder text-dark">Penalty Collection</span>
            </h3>
        </div>
        <div class="px-1">
            <div id="penalty_collection_chart" style="height: 300px; width:auto;"></div>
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

    const chart3 = new Chartisan({
        el: '#principal_collection_chart',
        url: "@chart('principal_collection_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#A5A5FF'])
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
                            color: 'rgba(225,240,255, .9)'
                        }, {
                            offset: 1,
                            color: 'rgba(225,240,255, .9)'
                        }])
                    }
                },
            ])
            .axis(true)
            .tooltip()
            .legend()
    });

    const chart4 = new Chartisan({
        el: '#interest_collection_chart',
        url: "@chart('interest_collection_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#FFB900'])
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
                            color: 'rgba(255,244,222, .9)'
                        }, {
                            offset: 1,
                            color: 'rgba(255,244,222, .9)'
                        }])
                    }
                },
            ])
            .axis(true)
            .tooltip()
            .legend()
    });

    const chart5 = new Chartisan({
        el: '#vat_collection_chart',
        url: "@chart('vat_collection_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#8984FD'])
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
                            color: 'rgba(238,229,255, .9)'
                        }, {
                            offset: 1,
                            color: 'rgba(238,229,255, .9)'
                        }])
                    }
                },
            ])
            .axis(true)
            .tooltip()
            .legend()
    });

    const chart6 = new Chartisan({
        el: '#penalty_collection_chart',
        url: "@chart('penalty_collection_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#F75360'])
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
                            color: 'rgba(255,226,229, .9)'
                        }, {
                            offset: 1,
                            color: 'rgba(255,226,229, .9)'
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