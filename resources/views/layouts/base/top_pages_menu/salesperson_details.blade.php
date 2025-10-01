<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
        <li class="menu-item">
            <a href="{{ route('salespersons.dashboard', $salesperson->id) }}" class="menu-link active">
                <span class="menu-text">Dashboard</span>
                <i class="menu-arrow"></i>
            </a>
        </li>

        <li class="menu-item dropdown dropdown-inline">
            <a href="#" class="menu-link" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="true"> 
                <span class="menu-text">Analysis</span>
                <i class="menu-arrow"></i>
            </a>

            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-left" style="width: 230px">
                <ul class="navi navi-hover">
                    <li class="navi-item">
                        <a href="{{ route('salespersons.itemsSalesComparison', $salesperson->id) }}" class="navi-link">
                        <span class="navi-text">Comparative Sales Per Item</span>
                        </a>
                    </li>
                    <li class="navi-item">
                        <a href="{{ route('salespersons.customersSalesComparison', $salesperson->id) }}" class="navi-link">
                        <span class="navi-text">Comparative Sales Per Customer</span>
                        </a>
                    </li>
                    <li class="navi-item">
                        <a href="{{ route('salespersons.itemPlacement', $salesperson->id) }}" class="navi-link">
                        <span class="navi-text">Item Placement</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>
        
        {{-- <li class="menu-item">
            <a href="{{ route('salespersons.customers', $salesperson->id) }}" class="menu-link">
                <span class="menu-text">Customers</span>
                <i class="menu-arrow"></i>
            </a>
        </li> --}}
        
        <li class="menu-item">
            <a href="{{ route('salespersons.sales', $salesperson->id) }}" class="menu-link">
                <span class="menu-text">Sales</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="{{ route('salespersons.receivables', $salesperson->id) }}" class="menu-link">
                <span class="menu-text">Account Receivables</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="{{ route('salespersons.collections', $salesperson->id) }}" class="menu-link">
                <span class="menu-text">Collections</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        
        {{-- <li class="menu-item">
            <a href="{{ route('salespersons.salespersonItems', $salesperson->id) }}" class="menu-link">
                <span class="menu-text">Items</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="{{ route('salespersons.commissions', $salesperson->id) }}" class="menu-link">
                <span class="menu-text">Commissions</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="{{ route('salespersons.settings', $salesperson->id) }}" class="menu-link">
                <span class="menu-text">Settings</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="{{ route('salespersons.performance', $salesperson->id) }}" class="menu-link">
                <span class="menu-text">Performance</span>
                <i class="menu-arrow"></i>
            </a>
        </li> --}}
    </ul>
</div>
<!--end::Header Menu-->