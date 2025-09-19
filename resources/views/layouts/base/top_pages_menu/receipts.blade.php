<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default d-flex align-items-center">
    <h5 class="text-dark font-weight-bold mb-0 mr-5">Receipts</h5>
    <ul class="menu-nav ">
        <li class="menu-item">
            <a href="{{ route('receipts.unsync') }}" class="menu-link">
                <span class="menu-text">Unsync</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('receipts.cancelledReceipts') }}" class="menu-link">
                <span class="menu-text">Cancelled Receipts</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
        @if(env('NFO_MODULE'))
            <li class="menu-item">
                <a href="{{ route('networkFlowOperations.index') }}" class="menu-link">
                    <span class="menu-text">Network Flow Operation</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('receipts.nfoListView') }}" class="menu-link">
                    <span class="menu-text">NFO List View</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('receipts.nfoBoardView') }}" class="menu-link">
                    <span class="menu-text">NFO Board View</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endif
    </ul>
</div>
<!--end::Header Menu-->