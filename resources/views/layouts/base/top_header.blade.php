<!--begin::Header-->
<div id="kt_header" class="header  header-fixed ">
    <!--begin::Container-->
    <div class=" container-fluid  d-flex align-items-stretch justify-content-between">
        <!--begin::Left Header Menu Wrapper-->
        <div class="header-menu-wrapper header-menu-wrapper-left" id="kt_header_menu_wrapper">
            @include('layouts.base.admin_switch_menu')
        </div>
        <!--end::Header Menu Wrapper-->

        <!--begin::Right Topbar-->
        <div class="topbar">

            <!--begin::User-->
            <div class="topbar-item">
                @if (auth()->user())
                    <div class="btn btn-icon btn-icon-mobile w-auto btn-clean d-flex align-items-center btn-lg px-2"
                        id="kt_quick_user_toggle">
                        <div class="d-flex flex-col align-items-end line-height-sm">
                            <div class="d-flex align-items-center mb-1">
                                <span class="text-muted font-weight-bold font-size-base d-none d-md-inline mr-1">Hi,</span>
                                <span class="text-dark-50 font-weight-bolder font-size-base d-none d-md-inline mr-3">
                                    @auth
                                        {{ ucwords(Auth::user()->name) }}
                                    @endauth
                                </span>
                            </div>
                            <span class="font-weight-bold text-muted text-sm mr-3">{{ companyDetails('Name') }}</span>
                        </div>
                        @if (Auth::user()->file)
                            <img src="{{ Auth::user()->file->url }}"
                                class="rounded mx-auto d-block img-thumbnail text-center"
                                style="height: 40px; width: 40px; object-fit:cover">
                        @else
                            <span class="symbol symbol-lg-40 symbol-25 symbol-light-success">
                                <span class="symbol-label font-weight-bold">
                                    <div class="symbol symbol-60 symbol-light-success">
                                        <div class="text-md">
                                            @auth
                                                {{ getNameInitials(Auth::user()->name) }}
                                            @endauth
                                        </div>
                                    </div>
                                </span>
                            </span>
                        @endif
                    </div>
                @endif
            </div>
            <!--end::User-->
        </div>
        <!--end::Topbar-->
    </div>
    <!--end::Container-->
</div>
<!--end::Header-->

@if (auth()->user())
    @include('layouts.base.widgets.quick_user')
@endif
{{-- @include('layouts.base.widgets.quick_chart') --}}
{{-- @include('layouts.base.widgets.quick_audit') --}}

<!--begin::Scrolltop-->
<div id="kt_scrolltop" class="scrolltop">
    <span class="svg-icon">
        <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Up-2.svg-->
        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
            viewBox="0 0 24 24" version="1.1">
            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                <polygon points="0 0 24 0 24 24 0 24" />
                <rect fill="#000000" opacity="0.3" x="11" y="10" width="2" height="10"
                    rx="1" />
                <path
                    d="M6.70710678,12.7071068 C6.31658249,13.0976311 5.68341751,13.0976311 5.29289322,12.7071068 C4.90236893,12.3165825 4.90236893,11.6834175 5.29289322,11.2928932 L11.2928932,5.29289322 C11.6714722,4.91431428 12.2810586,4.90106866 12.6757246,5.26284586 L18.6757246,10.7628459 C19.0828436,11.1360383 19.1103465,11.7686056 18.7371541,12.1757246 C18.3639617,12.5828436 17.7313944,12.6103465 17.3242754,12.2371541 L12.0300757,7.38413782 L6.70710678,12.7071068 Z"
                    fill="#000000" fill-rule="nonzero" />
            </g>
        </svg>
        <!--end::Svg Icon-->
    </span>
</div>
<!--end::Scrolltop-->
