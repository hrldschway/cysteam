<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default d-flex align-items-center">
    <h5 class="text-dark font-weight-bold mb-0 mr-5">Assets</h5>
    <ul class="menu-nav ">
    @if(config('modules.assets_module'))
            <li class="menu-item">
                <a href="{{ route('assets.categories') }}" class="menu-link">
                    <span class="menu-text">Asset Categories</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('assets.locations') }}" class="menu-link">
                    <span class="menu-text">Asset Locations</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endif
    </ul>
</div>
<!--end::Header Menu-->