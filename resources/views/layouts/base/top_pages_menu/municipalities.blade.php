<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
        @can('barangay_access')
            <li class="menu-item">
                <a href="{{ route('barangays.index') }}" class="menu-link active">
                    <span class="menu-text">Barangay</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan
    </ul>
</div>
<!--end::Header Menu-->