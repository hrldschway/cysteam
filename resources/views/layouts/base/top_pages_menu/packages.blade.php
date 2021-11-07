<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav ">
        @can('inventories_access')
            <li class="menu-item">
                <a href="{{ route('inventories.index') }}" class="menu-link">
                    <span class="menu-text">Inventories</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan

        @can('waybills_access')
            <li class="menu-item">
                <a href="{{ route('waybills.index') }}" class="menu-link">
                    <span class="menu-text">Waybills</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan

        @can('shelves_access')
            <li class="menu-item">
                <a href="{{ route('shelves.index') }}" class="menu-link">
                    <span class="menu-text">Shelves</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan

        @can('lots_access')
            <li class="menu-item">
                <a href="{{ route('lots.index') }}" class="menu-link">
                    <span class="menu-text">Lots</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan
        
        @can('warehouses_access')
            <li class="menu-item">
                <a href="{{ route('warehouses.index') }}" class="menu-link">
                    <span class="menu-text">Warehouses</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan

        @can('packages_access')
            <li class="menu-item menu-item-active">
                <a href="{{ route('packages.index') }}" class="menu-link">
                    <span class="menu-text">Packages</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan
    </ul>
</div>
<!--end::Header Menu-->