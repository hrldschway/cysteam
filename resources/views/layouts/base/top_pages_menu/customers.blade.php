<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default d-flex align-items-center">
    <h5 class="text-dark font-weight-bold mb-0 mr-5">Customers</h5>
    <ul class="menu-nav">
        @can('adjustments_access')
            @if(!config('modules.lending'))
                <li class="menu-item">
                    <a href="{{ route('adjustments.index') }}" class="menu-link active">
                        <span class="menu-text">Adjustment</span>
                        <i class="menu-arrow"></i>
                    </a>
                </li>
            @endif
        @endcan

    @if(!config('modules.lending'))
            <li class="menu-item">
                <a href="{{ route('customerGroups.index') }}" class="menu-link active">
                    <span class="menu-text">Customer Group</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endif

        @can('customer_categories_access')
            <li class="menu-item">
                <a href="{{ route('customerCategories.index') }}" class="menu-link active">
                    <span class="menu-text">Category</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan
        
        @can('deductions_access')
            @if(!config('modules.lending'))
                <li class="menu-item">
                    <a href="{{ route('deductions.index') }}" class="menu-link active">
                        <span class="menu-text">Deduction</span>
                        <i class="menu-arrow"></i>
                    </a>
                </li>
            @endif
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