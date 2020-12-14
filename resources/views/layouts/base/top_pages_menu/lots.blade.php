<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav ">
        <li class="menu-item">
            <a href="{{ route('inventories.index') }}" class="menu-link">
                <span class="menu-text">Inventory</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('waybills.index') }}" class="menu-link">
                <span class="menu-text">Waybill</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item  menu-item-submenu">
            <a href="{{ route('shelves.index') }}" class="menu-link">
                <span class="menu-text">Shelve</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item  menu-item-submenu">
            <a href="{{ route('lots.index') }}" class="menu-link">
                <span class="menu-text">Lots</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item  menu-item-submenu">
            <a href="{{ route('warehouses.index') }}" class="menu-link">
                <span class="menu-text">Warehouses</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('lots.expiration') }}" class="menu-link">
                <span class="menu-text">Monitor Medicines Expiration</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
    </ul>
</div>
<!--end::Header Menu-->