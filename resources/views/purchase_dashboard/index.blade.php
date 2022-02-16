@extends('layouts.admin')

@section('title', 'Dashboard')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Purchase Dashboard</a>
    </li>
@endsection

@section('content')
<div>
    <div class="row mb-5">
        <div class="col-xl-4">
            <div class="card card-custom card-stretch">
                <a href="{{ route('purchaseRequests.index') }}">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                        <div class="text-primary-50 font-size-h6 font-weight-bold">Purchase Request</div>
                        <i class="flaticon2-supermarket text-success icon-3x"></i>
                        </div>
                    </div>
                </a>
            </div>
          </div>
    
      <div class="col-xl-4">
        <div class="card card-custom card-stretch">
            <a href="{{ route('purchaseOrders.index') }}">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                            <div class="text-primary-50 font-size-h6 font-weight-bold">Purchase Order</div>
                            <i class="flaticon-file text-warning icon-3x"></i>
                    </div>
                </div>
            </a>
        </div>
      </div>
    
      <div class="col-xl-4">
        <div class="card card-custom card-stretch">
            <a href="{{ route('receiptEntries.index') }}">
                <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="text-primary-50 font-size-h6 font-weight-bold">Receipt Entry</div>
                            <i class="flaticon2-writing text-primary icon-3x"></i>
                        </div>
                </div>
            </a>
        </div>
      </div>
    </div>

    <div class="row">
        <div class="col-xl-6">
            <div class="card card-stretch gutter-b">
                <div class="card-header align-items-center border-0 mt-4">
                    <h4 class="align-items-start flex-column">
                        <span class="font-weight-bolder text-dark">Purchase Requests Status</span>
                    </h4>
                </div>
                <div class="px-1">
                    <div id="purchase_request_chart" style="height: 300px; width:auto;"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card card-stretch gutter-b">
                <div class="card-header align-items-center border-0 mt-4">
                    <h4 class="align-items-start flex-column">
                        <span class="font-weight-bolder text-dark">Purchase Orders Status</span>
                    </h4>
                </div>
                <div class="px-1">
                    <div id="purchase_order_chart" style="height: 300px; width:auto;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        const chart = new Chartisan({
            el: '#purchase_request_chart',
            url: "@chart('purchase_request_chart')",
            hooks: new ChartisanHooks()
                .colors(['#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF'])
                .datasets([{
                    type: 'pie',
                    radius: [10, 100],
                    center: ['50%', '50%'],
                    roseType: 'area',
                    itemStyle: {
                        borderRadius: 8
                    },
                }, ])
                .axis(false)
                .tooltip()
                .legend({
                    orient: 'horizontal',
                    top: 'left'
                }),
        });

        const chart2 = new Chartisan({
            el: '#purchase_order_chart',
            url: "@chart('purchase_order_chart')",
            hooks: new ChartisanHooks()
                .colors(['#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF'])
                .datasets([{
                    type: 'pie',
                    radius: [10, 100],
                    center: ['50%', '50%'],
                    roseType: 'area',
                    itemStyle: {
                        borderRadius: 8
                    },
                }, ])
                .axis(false)
                .tooltip()
                .legend({
                    orient: 'horizontal',
                    top: 'left'
                }),
        });
    </script>
 @endpush