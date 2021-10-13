<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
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
        
        @can('deductions_access')
            <li class="menu-item">
                <a href="{{ route('deductions.index') }}" class="menu-link active">
                    <span class="menu-text">Deduction</span>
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