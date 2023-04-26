<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav ">
        <li class="menu-item">
            <a href="{{ route('inventoryWithdrawals.index') }}" class="menu-link">
                <span class="menu-text">Inventory Withdrawal</span>
                <i class="menu-arrow"></i>
            </a>
        </li>

        <li class="menu-item menu-item-active">
            <a href="{{ route('inventoryWithdrawalGroups.index') }}" class="menu-link">
                <span class="menu-text">Inventory Withdrawal Group</span>
                <i class="menu-arrow"></i>
            </a>
        </li>

        <li class="menu-item">
            <a href="{{ route('inventoryWithdrawals.suppliersList') }}" class="menu-link">
                <span class="menu-text">Supplier Inventory Withdrawal</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
    </ul>
</div>
<!--end::Header Menu-->