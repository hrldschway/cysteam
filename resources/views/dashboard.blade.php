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

            <!--begin::Actions-->
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200">
            </div>

            <span class="text-muted font-weight-bold mr-4">#XRS-45670</span>

            <a href="#" class="btn btn-light-warning font-weight-bolder btn-sm">
                Add New
            </a>
            <!--end::Actions-->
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

            <!--begin::Dropdowns-->
            <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Quick actions" data-placement="left">
                <a href="#" class="btn btn-sm btn-clean btn-icon" data-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false">
                    <span class="svg-icon svg-icon-success svg-icon-lg">
                        <!--begin::Svg Icon | path:assets/media/svg/icons/Files/File-plus.svg--><svg
                            xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                            height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <polygon points="0 0 24 0 24 24 0 24" />
                                <path
                                    d="M5.85714286,2 L13.7364114,2 C14.0910962,2 14.4343066,2.12568431 14.7051108,2.35473959 L19.4686994,6.3839416 C19.8056532,6.66894833 20,7.08787823 20,7.52920201 L20,20.0833333 C20,21.8738751 19.9795521,22 18.1428571,22 L5.85714286,22 C4.02044787,22 4,21.8738751 4,20.0833333 L4,3.91666667 C4,2.12612489 4.02044787,2 5.85714286,2 Z"
                                    fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                <path
                                    d="M11,14 L9,14 C8.44771525,14 8,13.5522847 8,13 C8,12.4477153 8.44771525,12 9,12 L11,12 L11,10 C11,9.44771525 11.4477153,9 12,9 C12.5522847,9 13,9.44771525 13,10 L13,12 L15,12 C15.5522847,12 16,12.4477153 16,13 C16,13.5522847 15.5522847,14 15,14 L13,14 L13,16 C13,16.5522847 12.5522847,17 12,17 C11.4477153,17 11,16.5522847 11,16 L11,14 Z"
                                    fill="#000000" />
                            </g>
                        </svg>
                        <!--end::Svg Icon--></span> </a>
                <div class="dropdown-menu p-0 m-0 dropdown-menu-md dropdown-menu-right py-3">
                    <!--begin::Navigation-->
                    <ul class="navi navi-hover py-5">
                        <li class="navi-item">
                            <a href="#" class="navi-link">
                                <span class="navi-icon"><i class="flaticon2-drop"></i></span>
                                <span class="navi-text">New Group</span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <a href="#" class="navi-link">
                                <span class="navi-icon"><i class="flaticon2-list-3"></i></span>
                                <span class="navi-text">Contacts</span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <a href="#" class="navi-link">
                                <span class="navi-icon"><i class="flaticon2-rocket-1"></i></span>
                                <span class="navi-text">Groups</span>
                                <span class="navi-link-badge">
                                    <span class="label label-light-primary label-inline font-weight-bold">new</span>
                                </span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <a href="#" class="navi-link">
                                <span class="navi-icon"><i class="flaticon2-bell-2"></i></span>
                                <span class="navi-text">Calls</span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <a href="#" class="navi-link">
                                <span class="navi-icon"><i class="flaticon2-gear"></i></span>
                                <span class="navi-text">Settings</span>
                            </a>
                        </li>

                        <li class="navi-separator my-3"></li>

                        <li class="navi-item">
                            <a href="#" class="navi-link">
                                <span class="navi-icon"><i class="flaticon2-magnifier-tool"></i></span>
                                <span class="navi-text">Help</span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <a href="#" class="navi-link">
                                <span class="navi-icon"><i class="flaticon2-bell-2"></i></span>
                                <span class="navi-text">Privacy</span>
                                <span class="navi-link-badge">
                                    <span class="label label-light-danger label-rounded font-weight-bold">5</span>
                                </span>
                            </a>
                        </li>
                    </ul>
                    <!--end::Navigation-->
                </div>
            </div>
            <!--end::Dropdowns-->
        </div>
        <!--end::Toolbar-->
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
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">$5,209</span>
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
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">1000</span>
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
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">40</span>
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
                            <div class="font-size-h4 font-weight-bolder">$650</div>
                        </div>
                        <div class="col px-8 py-6">
                            <div class="font-size-sm text-muted font-weight-bold">Commission</div>
                            <div class="font-size-h4 font-weight-bolder">$233,600</div>
                        </div>
                    </div>
                    <!--end::Row-->
                    <!--begin::Row-->
                    <div class="row m-0">
                        <div class="col px-8 py-6 mr-8">
                            <div class="font-size-sm text-muted font-weight-bold">Annual Taxes</div>
                            <div class="font-size-h4 font-weight-bolder">$29,004</div>
                        </div>
                        <div class="col px-8 py-6">
                            <div class="font-size-sm text-muted font-weight-bold">Annual Income</div>
                            <div class="font-size-h4 font-weight-bolder">$1,480,00</div>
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
