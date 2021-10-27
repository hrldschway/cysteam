<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
        @can('customers_access')
            <li class="menu-item">
                <a href="{{ route('customers.index') }}" class="menu-link active">
                    <span class="menu-text">Customer</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan
        
        @can('adjustments_access')
            <li class="menu-item">
                <a href="{{ route('adjustments.index') }}" class="menu-link active">
                    <span class="menu-text">Adjustment</span>
                    <i class="menu-arrow"></i>
                </a>
            </li> 
        @endcan

        @can('customer_categories_access')
            <li class="menu-item">
                <a href="{{ route('customerCategories.index') }}" class="menu-link active">
                    <span class="menu-text">Category</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan

        @can('municipalities_access')
            <li class="menu-item">
                <a href="{{ route('municipalities.index') }}" class="menu-link active">
                    <span class="menu-text">Municipality</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan
    </ul>
</div>
<!--end::Header Menu-->