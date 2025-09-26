<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default d-flex align-items-center">
    <h5 class="text-dark font-weight-bold mb-0 mr-5">Payment</h5>
    <ul class="menu-nav">
    @if(!config('modules.lending'))
            <li class="menu-item">
                <a href="{{ route('deductions.deductionTypes', [$collection->id, $collectionTransaction->id]) }}" class="menu-link active">
                    <span class="menu-text">Deduction Types</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endif
    </ul>
</div>
<!--end::Header Menu-->