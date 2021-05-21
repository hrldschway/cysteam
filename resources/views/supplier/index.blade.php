@extends('layouts.admin')

@section('title', 'Create Supplier')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Suppliers</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                <div class="card-body">
                    <span
                        class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalSuppliers }}</span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                            Total Suppliers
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
                        <span class="font-weight-bolder text-dark">Mode of Payment</span>
                        <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                    </h3>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-2">
                    <div id="mode_of_payment_chart" style="height: 180px;"></div>
                </div>
                <!--end::Body-->
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card card-custom card-stretch gutter-b">
                <!--begin::Header-->
                <div class="card-header align-items-center border-0 mt-4">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="font-weight-bolder text-dark">Terms</span>
                        <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                    </h3>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body pt-2">
                    <div id="term_chart" style="height: 180px;"></div>
                </div>
                <!--end::Body-->
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            @if(auth()->user()->isSuperAdmin())
                <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('suppliers.export') }}">
                    <i class="icon-xl la la-download"></i> Export
                </a>

                <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('suppliers.importForm') }}">
                    <i class="icon-xl la la-upload"></i> Import
                </a>
            @endif
        </div>
    </div>

    {{-- Items Table --}}
    <x-items-table :items="$suppliers" :columns="['name', 'email', 'contacts', 'mode_of_payment', 'terms']" :header="['routeText' => 'Create Supplier']" />
    {{-- Items Table --}}
@endsection

@push('scripts')
    <script>
        const chart = new Chartisan({
            el: '#mode_of_payment_chart',
            url: "@chart('mode_of_payment_chart')",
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
            el: '#term_chart',
            url: "@chart('term_chart')",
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