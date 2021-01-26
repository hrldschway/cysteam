@extends('layouts.admin')

@section('title', 'Collectables')

@section('content')

<div class="subheader py-2 py-lg-6  subheader-solid " id="kt_subheader">
    <div class=" container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">

            <!--begin::Page Title-->
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5"></h5>
            <!--end::Page Title-->

            <!--begin::Action-->
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>

            @foreach(['All', $cartPaymentTypes['CREDIT'], $cartPaymentTypes['TRUCKING']] as $cartPaymentType)
                <a href="{{ route('reports.receivables', ['paymentType' => strtolower(str_replace(' ', '-', $cartPaymentType)), 'filter' => $filter]) }}" class="@if($paymentType == $cartPaymentType) btn btn-success @else text-muted @endif font-weight-bold mr-4">
                    {{ $cartPaymentType }}
                </a>
            @endforeach

        </div>
        <!--end::Info-->

        <x-date-filter :filter="$filter"/>

    </div>
</div>

<div class="row">
    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="fas fa-users icon-xl text-warning"></i>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">{{ $totalCustomersCount }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">@if($totalCustomersCount > 1) Customers @else Customer @endif</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>

    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="fas fa-chart-bar icon-xl text-warning"></i>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">{{ $totalTransactionsCount }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">@if($totalTransactionsCount > 1) Transactions @else Transaction @endif</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>

    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="fas fa-university icon-xl text-warning"></i>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($totalPayable ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">Total Payable</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
</div>

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Receivables
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchQuery" value="{{ request()->searchQuery }}" placeholder="Search for..."/>

                            <input type="hidden" name="filter" value="{{ $filter }}">

                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if($carts->isNotEmpty())
                        <!--begin: Datatable-->
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Reference Number</th>
                                    <th style="width: 25%;">Customer</th>
                                    <th>Total Payable</th>
                                    <th>Date of Transaction</th>
                                    <th>Payment Type</th>
                                    <th></th>
                                    <th style="width: 15%"></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($carts as $cart)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                       {{ $cart->reference_number  }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($cart->customer)
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-md d-block pb-2">
                                                            <a href="{{ route('customers.show', $cart->customer->id) }}">{{ $cart->customer->company }}</a>
                                                        </span>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-md d-block pb-2">
                                                            No Customer
                                                        </span>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($cart->total_sales ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ date('F j, Y H:i:s A', strtotime($cart->created_at)) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                       {{ $cart->payment_type  }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <a href="{{ route('reports.receivableDetail', $cart->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>

                                        <td class="text-center">
                                            <div class="d-flex align-items-center d-inline">
                                                <div class="ml-3">
                                                    <a href="{{ route('reports.collectReceivableForm', $cart->id) }}" class="btn btn-sm btn-primary">
                                                        Collect
                                                    </a>

                                                    <a href="{{ route('reports.receiptDetail', $cart->id) }}" class="btn btn-sm btn-primary">
                                                        Receipt
                                                    </a>
                                                </div>
                                            </div>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    @if(method_exists($carts, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $carts->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
