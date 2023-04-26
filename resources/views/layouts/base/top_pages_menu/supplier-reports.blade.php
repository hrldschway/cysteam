<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
        <li class="menu-item">
            <a href="{{ route('supplierReports.index', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" class="menu-link active">
                <span class="menu-text">Dashboard</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('supplierReports.supplierInventory') }}" class="menu-link active">
                <span class="menu-text">Inventories</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('supplierReports.comparativeSalesPerItem') }}" class="menu-link active">
                <span class="menu-text">Comparative Sales per Item</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('supplierReports.itemPlacement') }}" class="menu-link active">
                <span class="menu-text">Item Placement</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('supplierReports.supplierInventoryWithdrawals') }}" class="menu-link active">
                <span class="menu-text">Inventory Withdrawal</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('supplierReports.nationalKeyAccounts') }}" class="menu-link active">
                <span class="menu-text">National Key Accounts</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
    </ul>
</div>
<!--end::Header Menu-->