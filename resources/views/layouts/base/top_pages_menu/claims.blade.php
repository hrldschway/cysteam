<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default d-flex align-items-center">
    <h5 class="text-dark font-weight-bold mb-0 mr-5">Accounting</h5>
    <ul class="menu-nav">
        @if (auth()->user()->hasAnyRole(['Super Admin', 'Manager', 'Admin', 'Cashier', 'Purchaser']))
            @can('claim_types_access')
                <li class="menu-item">
                    <a href="{{ route('claimTypes.index') }}" class="menu-link active">
                        <span class="menu-text">Claim Types</span>
                        <i class="menu-arrow"></i>
                    </a>
                </li>
            @endcan
        @endif
    </ul>
</div>
<!--end::Header Menu-->