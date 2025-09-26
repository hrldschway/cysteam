<!DOCTYPE html>
<html lang="en">

<head>
    <base href="">
    <meta charset="utf-8" />
    <title>{{ config('app.name') }}</title>
    <meta name="description"
        content="Pharmacy Retail/Whole Seller POS | Medical Store Chemist Billing Software| Inventory | Business Monitoring" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <!--end::Fonts-->
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!--begin::Page Vendors Styles(used by this page)-->
    <link href="{{ asset('metronic/plugins/custom/fullcalendar/fullcalendar.bundle.css') }}" rel="stylesheet"
        type="text/css" />
    <!--end::Page Vendors Styles-->


    <!--begin::Global Theme Styles(used by all pages)-->
    <link href="{{ asset('metronic/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metronic/plugins/custom/prismjs/prismjs.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metronic/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <!--end::Global Theme Styles-->

    <!--begin::Layout Themes(used by all pages)-->

    <link href="{{ asset('metronic/css/themes/layout/header/base/light.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metronic/css/themes/layout/header/menu/light.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metronic/css/themes/layout/brand/dark.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metronic/css/themes/layout/aside/dark.css') }}" rel="stylesheet" type="text/css" />
    <!--end::Layout Themes-->

    <style>
        @media print {
            .no-printme {
                display: none;
            }

            .printme {
                display: block;
            }
        }
    </style>

    <link rel="shortcut icon" href="{{ config('company.icon') }}" />

    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('js/input_mask/jquery.inputmask.min.js') }}"></script>
    <script src="{{ asset('js/input_mask/inputmask.binding.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/alpine.min.js') }}" defer></script>

    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    @livewireStyles

	<!-- Add this at the bottom of your main layout file -->

	<script src="{{ asset('js/chat.js') }}" defer></script>
    <!-- Add this in the head section or styles section -->
    @push('styles')
    <style>
        /* Custom SweetAlert Styles */
        .swal2-popup-custom {
            min-width: 32em !important;
        }
        
        .swal2-title {
            margin-bottom: 1.5rem !important;
            font-size: 1.5rem !important;
        }
        
        .swal2-actions {
            margin-top: 1.5rem !important;
            width: 100% !important;
            justify-content: space-between !important;
        }
        
        .swal2-confirm, .swal2-cancel {
            flex: 0 0 45% !important;
        }
    </style>
    @endpush
</head>
<!--end::Head-->

<!--begin::Body-->

<body id="kt_body"
    class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading print-content-only position-relative">

    @if(companyDetails('alert_message'))
        @livewire('alert-message.index')
    @endif
    @if(checkIfExisting())
        @livewire('subscription-payments.alert-display')
    @endif

    @include('layouts.base.mobile_header')

	<div id="react-chat-widget"> sd</div>
	
    <div class="d-flex flex-column flex-root">
        <!--begin::Page-->
        <div class="d-flex flex-row flex-column-fluid page">
            @include('layouts.base.side_navigation')

            <!--begin::Wrapper-->
            <div class="d-flex flex-column flex-row-fluid wrapper" id="kt_wrapper">
                <!--begin::Content-->
                <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
                    @include('layouts.base.top_header')

                    <!--begin::Subheader-->
                    <div class="subheader py-2 py-lg-4  subheader-solid " id="kt_subheader">
                        <div
                            class=" container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
                            <!--begin::Info-->
                            <div class="d-flex align-items-center flex-wrap mr-2">
                                <!--begin::Breadcrumb-->
                                <ul
                                    class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
                                    @if (request()->route()->getName() == 'dashboard')
                                        <li class="breadcrumb-item">
                                            <a class="text-muted">Dashboard</a>
                                        </li>
                                    @else
                                        @yield('breadcrumb-items')
                                    @endif
                                </ul>
                                <!--end::Breadcrumb-->
                            </div>
                            <!--end::Info-->

                            @hasSection('showDateFilter')
                                <x-date-filter :filter="request()->filter" />
                            @endif
                            @hasSection('showDateFilterNoTime')
                                <x-date-filter-no-time :filter="request()->filter" />
                            @endif
                            @hasSection('showDateFilterWithYear')
                                <x-date-filter-with-year :filter="request()->filter" />
                            @endif
                            @hasSection('showDateFilterOnly')
                                <x-date-filter-only :filter="request()->filter" />
                            @endif
                            @yield('quick-search')
                        </div>
                    </div>
                    <!--end::Subheader-->

                    @yield('header')

                    <div class="d-flex flex-column-fluid">
                        <div
                            class="{{ isset($disabledContentWrapper) && $disabledContentWrapper ? '' : 'container' }}">
                            <!-- Display the status session message. -->
                            @if (session()->has('status'))
                                <!-- Status alert -->
                                <div class="alert alert-success alert-styled-left alert-dismissible">
                                    <button type="button" class="close"
                                        data-dismiss="alert"><span>&times;</span></button>
                                    {{ session()->get('status') }}
                                </div>
                                <!-- Status alert -->
                            @endif
                            <!-- Display the status session message. -->

                            <!-- Display the info status message. -->
                            @if (session()->has('info'))
                                <!-- Info alert -->
                                <div class="alert alert-info alert-styled-left alert-dismissible">
                                    <button type="button" class="close"
                                        data-dismiss="alert"><span>&times;</span></button>
                                    {{ session()->get('info') }}
                                </div>
                                <!-- Info alert -->
                            @endif

                            <!-- Display the info status message. -->
                            @if (session()->has('error'))
                                <!-- Info alert -->
                                <div class="alert alert-danger alert-styled-left alert-dismissible">
                                    <button type="button" class="close"
                                        data-dismiss="alert"><span>&times;</span></button>
                                    {{ session()->get('error') }}
                                </div>
                                <!-- Info alert -->
                            @endif

                            <!-- Display the info status message. -->
                            @yield('content')
                        </div>
                    </div>
                </div>
                <!--end::Content-->
                @include('layouts.base.footer')
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Page-->
    </div>
    <!--end::Main-->

    <!--begin::Global Config(global config for global JS scripts)-->
    <script>
        var KTAppSettings = {
            "breakpoints": {
                "sm": 576,
                "md": 768,
                "lg": 992,
                "xl": 1200,
                "xxl": 1400
            },
            "colors": {
                "theme": {
                    "base": {
                        "white": "#ffffff",
                        "primary": "#3699FF",
                        "secondary": "#E5EAEE",
                        "success": "#1BC5BD",
                        "info": "#8950FC",
                        "warning": "#FFA800",
                        "danger": "#F64E60",
                        "light": "#E4E6EF",
                        "dark": "#181C32"
                    },
                    "light": {
                        "white": "#ffffff",
                        "primary": "#E1F0FF",
                        "secondary": "#EBEDF3",
                        "success": "#C9F7F5",
                        "info": "#EEE5FF",
                        "warning": "#FFF4DE",
                        "danger": "#FFE2E5",
                        "light": "#F3F6F9",
                        "dark": "#D6D6E0"
                    },
                    "inverse": {
                        "white": "#ffffff",
                        "primary": "#ffffff",
                        "secondary": "#3F4254",
                        "success": "#ffffff",
                        "info": "#ffffff",
                        "warning": "#ffffff",
                        "danger": "#ffffff",
                        "light": "#464E5F",
                        "dark": "#ffffff"
                    }
                },
                "gray": {
                    "gray-100": "#F3F6F9",
                    "gray-200": "#EBEDF3",
                    "gray-300": "#E4E6EF",
                    "gray-400": "#D1D3E0",
                    "gray-500": "#B5B5C3",
                    "gray-600": "#7E8299",
                    "gray-700": "#5E6278",
                    "gray-800": "#3F4254",
                    "gray-900": "#181C32"
                }
            },
            "font-family": "Poppins"
        };
    </script>
    <!--end::Global Config-->

    <!--begin::Global Theme Bundle(used by all pages)-->
    <script src="{{ asset('metronic/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('metronic/plugins/custom/prismjs/prismjs.bundle.js') }}"></script>
    <script src="{{ asset('metronic/js/scripts.bundle.js') }}"></script>
    <!--end::Global Theme Bundle-->

    <!--begin::Page Vendors(used by this page)-->
    <script src="{{ asset('metronic/plugins/custom/fullcalendar/fullcalendar.bundle.js') }}"></script>
    <!--end::Page Vendors-->

    <!--begin::Page Scripts(used by this page)-->
    {{-- <script src="{{ asset('metronic/js/pages/widgets.js') }}"></script> --}}
    <!--end::Page Scripts-->

    <script src="{{ asset('js/Chart.min.js') }}" defer></script>

    <script src="{{ asset('js/datepicker.js') }}" defer></script>

    <script src="{{ asset('js/searchable-select.js') }}" defer></script>

    <!-- Charting library -->
    <script src="{{ asset('js/charts/echarts.min.js') }}"></script>
    <!-- Chartisan -->
    <script src="{{ asset('js/charts/chartisan_echarts.js') }}"></script>
    <!-- Your application script -->
    <script>
        $('.form-app-create').on('submit', function() {
            $('.btn-app-create').attr('disabled', 'true');
        })
    </script>

    @yield('scripts')
    @yield('script1')
    @livewire('livewire-ui-modal')
    @livewireScripts
    <x-livewire-alert::scripts />
    <x-livewire-alert::flash />
    @stack('scripts')
</body>
<!--end::Body-->

</html>
