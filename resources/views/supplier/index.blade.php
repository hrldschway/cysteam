@extends('layouts.admin')

@section('title', 'Create Supplier')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom  gutter-b">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">{{ $totalSuppliers }}</div>
                            <div class="text-black-50 font-size-md font-weight-bold">
                                Total Suppliers
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fa fa-user-friends text-success icon-2x"></i>
                        </div>
                    </div>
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
                    <div id="mode_of_payment_chart" style="height: 250px;"></div>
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
                    <div id="term_chart" style="height: 250px;"></div>
                </div>
                <!--end::Body-->
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            @if(auth()->user()->hasRole('Super Admin'))
                <a class="btn btn-primary m-2 float-right" href="{{ route('suppliers.export') }}">
                    <i class="icon-xl la la-download"></i> Export
                </a>

                <a class="btn btn-primary m-2 float-right" href="{{ route('suppliers.importForm') }}">
                    <i class="icon-xl la la-upload"></i> Import
                </a>
            @endif
        </div>
    </div>

    @livewire('supplier.index')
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