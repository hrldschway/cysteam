<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
        @can('purchase_requests_access')
            <li class="menu-item menu-item-active">
                <a href="{{ route('purchaseRequests.index') }}" class="menu-link active">
                    <span class="menu-text">Purchase Request</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan

        <li class="menu-item">
                <i class="la la-arrow-right menu-arrow text-xl"></i>
        </li>

        @can('purchase_orders_access')
            <li class="menu-item">
                <a href="{{ route('purchaseOrders.index') }}" class="menu-link">
                    <span class="menu-text">Purchase Order</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan

        <li class="menu-item">
            <i class="la la-arrow-right menu-arrow text-xl"></i>
        </li>

        @can('receipt_entries_access')
            <li class="menu-item">
                <a href="{{ route('receiptEntries.index') }}" class="menu-link">
                    <span class="menu-text">Receipt Entry</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan

        <li class="menu-item">
            <i class="la la-arrow-right menu-arrow text-xl"></i>
        </li>
        
        @can('purchase_orders_access')
            <li class="menu-item">
                <a href="{{ route('materialReceivingReports.index') }}" class="menu-link">
                    <span class="menu-text">Material Receiving Report</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan
    </ul>
</div>
<!--end::Header Menu-->