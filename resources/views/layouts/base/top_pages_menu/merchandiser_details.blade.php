<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
        <li class="menu-item">
            <a href="{{ route('merchandisers.customers', $merchandiser->id) }}" class="menu-link active">
                <span class="menu-text">Customers</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('merchandisers.purchaseOrders', $merchandiser->id) }}" class="menu-link active">
                <span class="menu-text">Purchase Orders</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
    </ul>
</div>
<!--end::Header Menu-->