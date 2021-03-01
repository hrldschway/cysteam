@extends('layouts.admin')

@section('title', 'Debts')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Debts</a>
    </li>
@endsection

@section('content')

    <div class="row">
        {{-- Total Balance --}}
        <div class="col-xl-6">
            <!--begin::Stats Widget 29-->
            <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                <!--begin::Body-->
                <div class="card-body">
                    <i class="flaticon2-analytics-2 text-success"></i>
                    <span
                        class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($totalDebts ?? 0, 'PHP')</span>
                    <span class="font-weight-bold text-muted font-size-sm">
                        Total Debts
                    </span>
                </div>
                <!--end::Body-->
            </div>
            <!--end::Stats Widget 29-->
        </div>
        {{-- Total Balance --}}

        {{-- Customers --}}
        <div class="col-xl-6">
            <!--begin::Stats Widget 29-->
            <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                <!--begin::Body-->
                <div class="card-body">
                    <i class="flaticon2-analytics-2 text-success"></i>
                    <span
                        class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">{{ $customers->count() }}</span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Total Customers
                    </span>
                </div>
                <!--end::Body-->
            </div>
            <!--end::Stats Widget 29-->
        </div>
        {{-- Customers --}}
    </div>

    @livewire('debts.index')

@endsection
