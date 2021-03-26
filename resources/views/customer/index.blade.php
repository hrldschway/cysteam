@extends('layouts.admin')

@section('title', 'Customers')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Customers</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalCustomerCounts }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                        Total Customers
                </span>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalCustomerIndebted }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Customer Indebted
                </span>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalCustomerTransactions }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                        Total Customer who had a transaction within 30days
                </span>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-6">
        <div class="card card-custom card-stretch gutter-b">
            <!--begin::Header-->
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="card-title align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Customer Category</span>
                    <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                </h3>
            </div>
            <!--end::Header-->
            <!--begin::Body-->
            <div class="card-body pt-2">
                <div id="customer_category_chart" style="height: 280px;"></div>
            </div>
            <!--end::Body-->
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card card-custom card-stretch gutter-b">
            <!--begin::Header-->
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="card-title align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Customer Address</span>
                    <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                </h3>
            </div>
            <!--end::Header-->
            <!--begin::Body-->
            <div class="card-body pt-2">
                <div id="customer_address_chart" style="height: 280px;"></div>
            </div>
            <!--end::Body-->
        </div>
    </div>
</div>
@livewire('customer.index')

@endsection
@push('scripts')
    <script>
        const chart = new Chartisan({
            el: '#customer_category_chart',
            url: "@chart('customer_category_chart')",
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
            el: '#customer_address_chart',
            url: "@chart('customer_address_chart')",
            hooks: new ChartisanHooks()
                .colors(['#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF'])
                // .datasets(['bar'])
                .datasets([{
                    type: 'pie',
                    radius: ['40%', '80%']
                }, ])
                .axis(false)
                .tooltip()
        });
    </script>
@endpush