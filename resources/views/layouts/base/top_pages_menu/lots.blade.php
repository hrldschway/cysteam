<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav ">
        <li class="menu-item">
            <a href="{{ route('inventories.index') }}" class="menu-link">
                <span class="menu-text">Inventories</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('waybills.index') }}" class="menu-link">
                <span class="menu-text">Waybills</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('shelves.index') }}" class="menu-link">
                <span class="menu-text">Shelves</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item menu-item-active">
            <a href="{{ route('lots.index') }}" class="menu-link">
                <span class="menu-text">Lots</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('warehouses.index') }}" class="menu-link">
                <span class="menu-text">Warehouses</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item @route('lots.expiration') menu-item-active @endroute">
            <a href="{{ route('lots.expiration') }}" class="menu-link">
                <span class="menu-text">Monitor Items Expiration</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
    </ul>
</div>
<!--end::Header Menu-->