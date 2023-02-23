<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default d-flex align-items-center">
    <h5 class="text-dark font-weight-bold mb-0 mr-5">Lending</h5>
    <ul class="menu-nav ">

        <li class="menu-item">
            <a href="{{ route('lendingDashboards.portfolio') }}" class="menu-link">
                <span class="menu-text">Portfolio</span>
                <i class="menu-arrow"></i>
            </a>
        </li>

        <li class="menu-item menu-item-active">
            <a href="{{ route('lendingDashboards.accountsOverview') }}" class="menu-link">
                <span class="menu-text">Accounts Overview</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        
        {{-- <li class="menu-item">
            <a href="{{ route('lendingDashboards.lendingDashboard') }}" class="menu-link">
                <span class="menu-text">Detailed View</span>
                <i class="menu-arrow"></i>
            </a>
        </li> --}}
    </ul>
</div>
<!--end::Header Menu-->