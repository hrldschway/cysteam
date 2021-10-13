<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
        @can('chart_of_accounts_access')
            <li class="menu-item">
                <a href="{{ route('chartOfAccounts.index') }}" class="menu-link active">
                    <span class="menu-text">Index</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan
        
        {{-- <li class="menu-item">
            <a href="{{ route('chartOfAccounts.treeView') }}" class="menu-link">
                <span class="menu-text">Tree View</span>
                <i class="menu-arrow"></i>
            </a>
        </li> --}}
    </ul>
</div>
<!--end::Header Menu-->