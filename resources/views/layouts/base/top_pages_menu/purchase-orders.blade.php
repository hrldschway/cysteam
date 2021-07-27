<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
        <li class="menu-item">
            <a href="{{ route('purchaseRequests.index') }}" class="menu-link active">
                <span class="menu-text">Purchase Request</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item">
                <i class="la la-arrow-right menu-arrow text-xl"></i>
        </li>
        <li class="menu-item  menu-item-active">
            <a href="{{ route('purchaseOrders.index') }}" class="menu-link">
                <span class="menu-text">Purchase Order</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item">
            <i class="la la-arrow-right menu-arrow text-xl"></i>
        </li>
        <li class="menu-item">
            <a href="{{ route('receiptEntries.index') }}" class="menu-link">
                <span class="menu-text">Receipt Entry</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
</div>
<!--end::Header Menu-->