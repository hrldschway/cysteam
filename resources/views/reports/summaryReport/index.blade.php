@extends('layouts.admin')

@section('title', 'Sales By Item')

@section('content')
<div class="subheader py-2 py-lg-6  subheader-solid " id="kt_subheader">
    <div class=" container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">

        </div>
        <!--end::Info-->

        <x-date-filter :filter="$filter"/>

    </div>
</div>
<div class="row">
    {{-- Receipts --}}
    <div class="col-xl-6">
        <div class="card card-custom bgi-no-repeat gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="font-weight-bold text-muted  font-size-h4">Total Receipts </span>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-0 d-block">
                    {{ $totalCartsCount }}
                </span>
            </div>
        </div>
    </div>
    {{-- Receipts --}}

    {{-- Items --}}
    <div class="col-xl-6">
        <div class="card card-custom bgi-no-repeat gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="font-weight-bold text-muted  font-size-h4">Total Sales by Items </span>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-0 d-block">
                    @money($totalGrossProfitItems ?? 0, 'PHP')
                </span>
            </div>
        </div>
    </div>
    {{-- Items --}}

    {{-- Salespersons --}}
    <div class="col-xl-6">
        <div class="card card-custom gutter-b">
            <div class="card-body">
                <div class="font-weight-bold text-muted  font-size-h4 d-flex justify-content-between mb-4 border-bottom">
                    <span>Total Sales by Salespersons</span>
                    <span>@money($totalGrossProfit ?? 0, 'PHP')</span>
                </div>
                <table class="table table-hover table-responsive-md border-bottom-0 table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <tbody>
                        @foreach ($users as $user)
                        <tr class="d-flex align-items-center justify-content-between">
                            <td class="d-flex align-items-center p-1 border-bottom-0">
                                @if((method_exists($user, 'thumbnails') && $user->thumbnails()->isNotEmpty()))
                                <img src="{{ $user->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center"
                                    style="height: 30px">
                                @else
                                <div class="symbol symbol-30 symbol-light-success">
                                    <div class="symbol-label">
                                        {{ strToUpper(substr($user->name, 0, 3)) }}
                                    </div>
                                </div>
                                @endif
                                <div>
                                    <span
                                        class="font-size-lg text-dark-75 primary font-weight-bolder ml-3">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="p-1 border-bottom-0">
                                <div class=" font-weight-bold text-dark-50 font-size-base">
                                    @money($user->salesperson_gross_profit ?? 0, 'PHP')
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- Salespersons --}}
    {{-- Principals --}}
    <div class="col-xl-6">
        <div class="card card-custom gutter-b">
            <div class="card-body">
                <div class="font-weight-bold text-muted  font-size-h4 d-flex justify-content-between mb-4 border-bottom">
                    <span>Total Sales by Principals</span>
                    <span>@money($suppliersTotalSales ?? 0 , 'PHP')</span>
                </div>
                <table class="table table-hover table-responsive-md border-bottom-0 table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <tbody>
                        @foreach ($suppliers as $supplier)
                        <tr class="d-flex align-items-center justify-content-between">
                            <td class="d-flex align-items-center p-1 border-bottom-0">
                                <div class="symbol symbol-30 mr-3 symbol-light-success">
                                    <div class="symbol-label">
                                        {{ strToUpper(substr($supplier->name, 0, 3)) }}
                                    </div>
                                </div>
                                <div>
                                    <span
                                        class="font-size-lg text-dark-75 primary font-weight-bolder">{{ $supplier->name }}</span>
                                </div>
                            </td>
                            <td class="p-1 border-bottom-0">
                                <div class=" font-weight-bold text-dark-50 font-size-base">
                                    @money($supplier->total_sales ?? 0, 'PHP')
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- Principals --}}

    {{-- Channels --}}
    <div class="col-xl-6">
        <div class="card card-custom gutter-b">
            <div class="card-body">
                <div class="font-weight-bold text-muted  font-size-h4 d-flex justify-content-between mb-4 border-bottom">
                    <span>Total Sales by Channels</span>
                    <span>@money($channelsTotalSales ?? 0 , 'PHP')</span>
                </div>
                <table class="table table-hover table-responsive-md border-bottom-0 table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <tbody>
                        @foreach ($customerCategories as $key => $customerCategory)
                        <tr class="d-flex align-items-center justify-content-between">
                            <td class="d-flex align-items-center p-1 border-bottom-0">
                                <div class="symbol symbol-30 mr-3 symbol-light-success">
                                    <div class="symbol-label">
                                        {{ strToUpper(substr( $customerCategory['name'], 0, 3)) }}
                                    </div>
                                </div>
                                <div>
                                    <span
                                        class="font-size-lg text-dark-75 primary font-weight-bolder">{{  $customerCategory['name'] }}</span>
                                </div>
                            </td>
                            <td class="p-1 border-bottom-0">
                                <div class=" font-weight-bold text-dark-50 font-size-base">
                                    @money($customerCategory['sales'] ?? 0, 'PHP')
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- Channels --}}
    {{-- Areas --}}
    <div class="col-xl-6">
        <div class="card card-custom gutter-b">
            <div class="card-body">
                <div class="font-weight-bold text-muted  font-size-h4 d-flex justify-content-between mb-4 border-bottom">
                    <span>Total Sales by Areas</span>
                    <span>@money($areasTotalSales ?? 0 , 'PHP')</span>
                </div>
                <table class="table table-hover table-responsive-md border-bottom-0 table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <tbody>
                        @foreach ($municipalities as $key => $municipality)
                        <tr class="d-flex align-items-center justify-content-between">
                            <td class="d-flex align-items-center p-1 border-bottom-0">
                                <i class="fa fa-genderless text-primary icon-xl mr-2"></i>
                                <div>
                                    <span
                                        class="font-size-lg text-dark-75 primary font-weight-bolder">{{  $municipality['name'] }}</span>
                                </div>
                            </td>
                            <td class="p-1 border-bottom-0">
                                <div class=" font-weight-bold text-dark-50 font-size-base">
                                    @money($municipality['sales'] ?? 0, 'PHP')
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- Areas--}}
</div>

@endsection
