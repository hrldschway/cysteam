<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
        <li class="menu-item">
            <a href="{{ route('supplierReports.index', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}"
                class="menu-link active">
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
        <li class="menu-item dropdown dropdown-inline">
            <a href="#" class="menu-link d-flex align-items-center text-hover-primary" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="true"> 
                <span class="menu-text">Items Sales</span>
                <i class="la la-angle-down ml-2"></i>
            </a>

            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-left" style="width: 230px">
                <ul class="navi navi-hover">
                    <li class="navi-item">
                        <a href="{{ route('supplierReports.comparativeSalesPerItem') }}" class="navi-link">
                            <span class="navi-text">Comparative Sales per Item</span>
                        </a>
                    </li>
                    <li class="navi-item">
                        <a href="{{ route('supplierReports.itemPlacement') }}" class="navi-link">
                            <span class="navi-text">Item Placement</span>
                        </a>
                    </li>
                    <li class="navi-item">
                        <a href="{{ route('supplierReports.salesByItem') }}" class="navi-link">
                            <span class="navi-text">Sales by Item</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="menu-item">
            <a href="{{ route('supplierReports.salesByMonth') }}" class="menu-link active">
                <span class="menu-text">
                    Sales Year to Date
                </span>
                <i class="menu-arrow"></i>
            </a>
        </li>

        <li class="menu-item dropdown dropdown-inline">
            <a href="#" class="menu-link d-flex align-items-center text-hover-primary" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="true"> 
                <span class="menu-text">National Key Accounts</span>
                <i class="la la-angle-down ml-2"></i>
            </a>

            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-left" style="width: 230px">
                <ul class="navi navi-hover">
                    <li class="navi-item">
                        <a href="{{ route('supplierReports.inventoryWithdrawals') }}" class="navi-link">
                            <span class="navi-text">Inventory Withdrawals</span>
                        </a>
                    </li>
                    <li class="navi-item">
                        <a href="{{ route('supplierReports.supplierInventoryWithdrawalItems') }}" class="navi-link">
                            <span class="navi-text">Inventory Withdrawal Items</span>
                        </a>
                    </li>
                    <li class="navi-item">
                        <a href="{{ route('supplierReports.nationalKeyAccounts') }}" class="navi-link">
                            <span class="navi-text">Top Items</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>
    </ul>
</div>
<!--end::Header Menu-->