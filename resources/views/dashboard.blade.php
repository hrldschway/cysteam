@extends('layouts.admin')

@section('header')
<!--begin::Subheader-->
<div class="subheader py-2 py-lg-4  subheader-solid " id="kt_subheader">
    <div class=" container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">

            <!--begin::Page Title-->
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                Dashboard </h5>
            <!--end::Page Title-->
        </div>
        <!--end::Info-->

        <!--begin::Toolbar-->
        <div class="d-flex align-items-center">
            <!--begin::Actions-->
            <a href="#" class="btn btn-clean  btn-sm font-weight-bold font-size-base mr-1">
                Today
            </a>
            <a href="#" class="btn btn-clean btn-sm font-weight-bold font-size-base  mr-1">
                Month
            </a>
            <a href="#" class="btn btn-clean btn-sm font-weight-bold font-size-base mr-1">
                Year
            </a>
            <!--end::Actions-->

            <!--begin::Daterange-->
            <a href="#" class="btn btn-sm btn-light font-weight-bold mr-2" id="kt_dashboard_daterangepicker"
                data-toggle="tooltip" title="Select dashboard daterange" data-placement="left">
                <span class="text-muted font-size-base font-weight-bold mr-2"
                    id="kt_dashboard_daterangepicker_title">Today</span>
                <span class="text-primary font-size-base font-weight-bolder" id="kt_dashboard_daterangepicker_date">Aug
                    16</span>
            </a>
            <!--end::Daterange-->
        </div>
    </div>
</div>
<!--end::Subheader-->
@endsection

@section('content')
<div class="row">
    <div class="col-xl-3">
        <!--begin::Stats Widget 25-->
        <div class="card card-custom bg-light-success card-stretch gutter-b">
            <!--begin::Body-->
            <div class="card-body">
                <i class="la la-money text-success" style="font-size: 50px"></i>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">Php 5,209</span>
                <span class="font-weight-bold text-muted  font-size-h2">Daily Sales</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 25-->
    </div>

    <div class="col-xl-3">
        <!--begin::Stats Widget 25-->
        <div class="card card-custom bg-light-danger card-stretch gutter-b">
            <!--begin::Body-->
            <div class="card-body">
                <i class="la la-stack-overflow text-success" style="font-size: 50px"></i>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">1,000</span>
                <span class="font-weight-bold text-muted  font-size-h2">Total Inventory</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 25-->
    </div>

    <div class="col-xl-3">
        <!--begin::Stats Widget 25-->
        <div class="card card-custom bg-white card-stretch gutter-b">
            <!--begin::Body-->
            <div class="card-body">
                <i class="la la-list text-success" style="font-size: 50px"></i>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">Php 40</span>
                <span class="font-weight-bold text-muted  font-size-h2">Total Orders</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 25-->
    </div>

    <div class="col-xl-3">
        <!--begin::Stats Widget 25-->
        <div class="card card-custom bg-dark card-stretch gutter-b">
            <!--begin::Body-->
            <div class="card-body">
                <i class="la la-list text-success" style="font-size: 50px"></i>
                <span class="card-title font-weight-bolder text-light font-size-h2 mb-0 mt-6 d-block">40</span>
                <span class="font-weight-bold text-muted  font-size-h2">Total Projects</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 25-->
    </div>
</div>

<!--begin::Row-->
<div class="row">
    <div class="col-xl-4">
        <!--begin::Mixed Widget 4-->
        <div class="card card-custom bg-radial-gradient-success gutter-b card-stretch">
            <!--begin::Header-->
            <div class="card-header border-0 py-5">
                <h3 class="card-title font-weight-bolder text-white">Princemark Drugmark Sales Progress</h3>
            </div>
            <!--end::Header-->
            <!--begin::Body-->
            <div class="card-body d-flex flex-column p-0">
                <!--begin::Chart-->
                <div id="kt_mixed_widget_4_chart" style="height: 200px"></div>
                <!--end::Chart-->

                <!--begin::Stats-->
                <div class="card-spacer bg-white card-rounded flex-grow-1">
                    <!--begin::Row-->
                    <div class="row m-0">
                        <div class="col px-8 py-6 mr-8">
                            <div class="font-size-sm text-muted font-weight-bold">Average Sale</div>
                            <div class="font-size-h4 font-weight-bolder">Php 6,500</div>
                        </div>
                        <div class="col px-8 py-6">
                            <div class="font-size-sm text-muted font-weight-bold">Total Sales</div>
                            <div class="font-size-h4 font-weight-bolder">Php 233,600</div>
                        </div>
                    </div>
                    <!--end::Row-->
                    <!--begin::Row-->
                    <div class="row m-0">
                        <div class="col px-8 py-6 mr-8">
                            <div class="font-size-sm text-muted font-weight-bold">Annual Taxes</div>
                            <div class="font-size-h4 font-weight-bolder">Php 29,004</div>
                        </div>
                        <div class="col px-8 py-6">
                            <div class="font-size-sm text-muted font-weight-bold">Annual Income</div>
                            <div class="font-size-h4 font-weight-bolder">Php 1,480,00</div>
                        </div>
                    </div>
                    <!--end::Row-->
                </div>
                <!--end::Stats-->
            </div>
            <!--end::Body-->
        </div>
    </div>

    <div class="col-xl-4">
        <!--begin::Mixed Widget 15-->
        <div class="card card-custom gutter-b card-stretch">
            <!--begin::Header-->
            <div class="card-header border-0 pt-5">
                <h3 class="card-title font-weight-bolder ">Top Selling Medicine</h3>
            </div>
            <!--end::Header-->
            <!--begin::Body-->
            <div class="card-body d-flex flex-column">
                <!--begin::Chart-->
                <div class="flex-grow-1">
                    <div id="kt_mixed_widget_15_chart" style="height: 100px"></div>
                </div>
                <!--end::Chart-->

                <!--begin::Items-->
                <div class="mt-5">
                    <!--begin::Item-->
                    <div class="d-flex align-items-center justify-content-between mb-5">
                        <!--begin::Section-->
                        <div class="d-flex align-items-center mr-2">
                            <!--begin::Symbol-->
                            <div class="symbol symbol-50 symbol-light mr-3 flex-shrink-0">
                                <div class="symbol-label">
                                    <img src="assets/media/svg/misc/006-plurk.svg" alt="" class="h-50" alt="" />
                                </div>
                            </div>
                            <!--end::Symbol-->

                            <!--begin::Title-->
                            <div>
                                <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Paracetamol</span>
                                <div class="font-size-sm text-muted font-weight-bold mt-1">Biogesic
                                </div>
                            </div>
                            <!--end::Title-->
                        </div>
                        <!--end::Section-->

                        <!--begin::Label-->
                        <div
                            class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-base">
                            +82$</div>
                        <!--end::Label-->
                    </div>
                    <!--end::Item-->
                </div>

                <!--begin::Items-->
                <div class="mt-5">
                    <!--begin::Item-->
                    <div class="d-flex align-items-center justify-content-between mb-5">
                        <!--begin::Section-->
                        <div class="d-flex align-items-center mr-2">
                            <!--begin::Symbol-->
                            <div class="symbol symbol-50 symbol-light mr-3 flex-shrink-0">
                                <div class="symbol-label">
                                    <img src="assets/media/svg/misc/006-plurk.svg" alt="" class="h-50" alt="" />
                                </div>
                            </div>
                            <!--end::Symbol-->

                            <!--begin::Title-->
                            <div>
                                <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Paracetamol</span>
                                <div class="font-size-sm text-muted font-weight-bold mt-1">Biogesic
                                </div>
                            </div>
                            <!--end::Title-->
                        </div>
                        <!--end::Section-->

                        <!--begin::Label-->
                        <div
                            class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-base">
                            +82$</div>
                        <!--end::Label-->
                    </div>
                    <!--end::Item-->
                </div>

                <!--begin::Items-->
                <div class="mt-5">
                    <!--begin::Item-->
                    <div class="d-flex align-items-center justify-content-between mb-5">
                        <!--begin::Section-->
                        <div class="d-flex align-items-center mr-2">
                            <!--begin::Symbol-->
                            <div class="symbol symbol-50 symbol-light mr-3 flex-shrink-0">
                                <div class="symbol-label">
                                    <img src="assets/media/svg/misc/006-plurk.svg" alt="" class="h-50" alt="" />
                                </div>
                            </div>
                            <!--end::Symbol-->

                            <!--begin::Title-->
                            <div>
                                <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Paracetamol</span>
                                <div class="font-size-sm text-muted font-weight-bold mt-1">Biogesic
                                </div>
                            </div>
                            <!--end::Title-->
                        </div>
                        <!--end::Section-->

                        <!--begin::Label-->
                        <div
                            class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-base">
                            +82$</div>
                        <!--end::Label-->
                    </div>
                    <!--end::Item-->
                </div>

                <!--begin::Items-->
                <div class="mt-5">
                    <!--begin::Item-->
                    <div class="d-flex align-items-center justify-content-between mb-5">
                        <!--begin::Section-->
                        <div class="d-flex align-items-center mr-2">
                            <!--begin::Symbol-->
                            <div class="symbol symbol-50 symbol-light mr-3 flex-shrink-0">
                                <div class="symbol-label">
                                    <img src="assets/media/svg/misc/006-plurk.svg" alt="" class="h-50" alt="" />
                                </div>
                            </div>
                            <!--end::Symbol-->

                            <!--begin::Title-->
                            <div>
                                <span class="font-size-h6 text-dark-75 primary font-weight-bolder">Paracetamol</span>
                                <div class="font-size-sm text-muted font-weight-bold mt-1">Biogesic
                                </div>
                            </div>
                            <!--end::Title-->
                        </div>
                        <!--end::Section-->

                        <!--begin::Label-->
                        <div
                            class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-base">
                            +82$</div>
                        <!--end::Label-->
                    </div>
                    <!--end::Item-->
                </div>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Mixed Widget 15-->
    </div>

    <div class="col-xl-4">
        <!--begin::List Widget 10-->
        <div class="card card-custom  card-stretch gutter-b">
            <!--begin::Header-->
            <div class="card-header border-0">
                <h3 class="card-title font-weight-bolder text-dark">Notifications</h3>
            </div>
            <!--end::Header-->

            <!--begin::Body-->
            <div class="card-body pt-0">
                <!--begin::Item-->
                <div class="mb-6">
                    <!--begin::Content-->
                    <div class="d-flex align-items-center flex-grow-1">
                        <div class="d-flex align-items-center w-100">
                            <!--begin::Info-->
                            <i class="fa fa-genderless text-warning icon-xl mr-4"></i>
                            <div class="d-flex flex-column py-2 w-100">
                                <span class="text-dark-75 font-weight-bold font-size-lg mb-1">
                                    Paracetamol
                                </span>
                                <span class="text-muted font-weight-bold">
                                    Due in 2 Days
                                </span>
                            </div>
                            <span class="label label-lg label-danger label-inline w-50 font-weight-bold py-4">
                                Low Stock
                            </span>
                        </div>
                        <!--end::Section-->
                    </div>
                    <!--end::Content-->
                </div>
                <!--end::Item-->

                <!--begin::Item-->
                <div class="mb-6">
                    <!--begin::Content-->
                    <div class="d-flex align-items-center flex-grow-1">
                        <div class="d-flex align-items-center w-100">
                            <!--begin::Info-->
                            <i class="fa fa-genderless text-warning icon-xl mr-4"></i>
                            <div class="d-flex flex-column py-2 w-100">
                                <span class="text-dark-75 font-weight-bold font-size-lg mb-1">
                                    Paracetamol
                                </span>
                                <span class="text-muted font-weight-bold">
                                    Due in 2 Days
                                </span>
                            </div>
                            <span class="label label-lg label-danger label-inline w-50 font-weight-bold py-4">
                                Near Expire
                            </span>
                        </div>
                        <!--end::Section-->
                    </div>
                    <!--end::Content-->
                </div>
                <!--end::Item-->
            </div>
            <!--end: Card Body-->
        </div>
        <!--end: Card-->
        <!--end: List Widget 10-->
    </div>
</div>
@endsection
