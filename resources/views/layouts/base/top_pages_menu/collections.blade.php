<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default d-flex align-items-center">
    <h5 class="text-dark font-weight-bold mb-0 mr-5">Receivables</h5>
    <ul class="menu-nav">
        <li class="menu-item">
            <a href="{{ route('collections.collectionTransactions') }}" class="menu-link active">
                <span class="menu-text">Transactions</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
    @if(!config('modules.lending'))
            <li class="menu-item">
                <a href="{{ route('collections.customerGroups') }}" class="menu-link active">
                    <span class="menu-text">Customer Groups Receivables</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endif
    </ul>
</div>
<!--end::Header Menu-->