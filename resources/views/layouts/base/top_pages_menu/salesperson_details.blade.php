<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
        <li class="menu-item">
            <a href="{{ route('salespersons.dashboard', $salesperson->id) }}" class="menu-link active">
                <span class="menu-text">Dashboard</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="{{ route('salespersons.customers', $salesperson->id) }}" class="menu-link">
                <span class="menu-text">Customers</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="{{ route('salespersons.sales', $salesperson->id) }}" class="menu-link">
                <span class="menu-text">Sales</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="{{ route('salespersons.receivables', $salesperson->id) }}" class="menu-link">
                <span class="menu-text">Receivables</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="{{ route('salespersons.collections', $salesperson->id) }}" class="menu-link">
                <span class="menu-text">Collections</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="{{ route('salespersons.performance', $salesperson->id) }}" class="menu-link">
                <span class="menu-text">Performance</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
    </ul>
</div>
<!--end::Header Menu-->