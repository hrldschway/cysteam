<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default d-flex align-items-center">
    <h5 class="text-dark font-weight-bold mb-0 mr-5">Comparative Sales</h5>
    <ul class="menu-nav">
    @if(!config('modules.lending'))
            <li class="menu-item">
                <a href="{{ route('comparativeSales.items') }}" class="menu-link active">
                    <span class="menu-text">Items</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endif
    @if(!config('modules.lending'))
            <li class="menu-item">
                <a href="{{ route('comparativeSales.customers') }}" class="menu-link active">
                    <span class="menu-text">Customers</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endif
    </ul>
</div>
<!--end::Header Menu-->