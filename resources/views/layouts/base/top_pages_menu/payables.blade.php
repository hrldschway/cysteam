<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
        @can('payables_access')
            <li class="menu-item menu-item-active">
                <a href="{{ route('payables.index') }}" class="menu-link active">
                    <span class="menu-text">Payables</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan

        <li class="menu-item">
            <i class="la la-arrow-right menu-arrow text-xl"></i>
        </li>

        @can('payable_transactions_access')
            <li class="menu-item">
                <a href="{{ route('payableTransactions.index') }}" class="menu-link">
                    <span class="menu-text">Payable Transactions</span>
                    <i class="menu-arrow"></i>
                </a>
            </li> 
        @endcan
    </ul>
</div>
<!--end::Header Menu-->