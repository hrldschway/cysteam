<!--begin::Mixed Widget 15-->
<div class="card card-custom gutter-b card-stretch">
    <!--begin::Header-->
    <div class="card-header border-0 pt-5">
        <h3 class="card-title font-weight-bolder ">Top Selling Medicine</h3>
    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body d-flex flex-column">
        <!--begin::Chart-->
        <div class="flex-grow-1">
            <div id="kt_mixed_widget_15_chart" style="height: 100px"></div>
        </div>
        <!--end::Chart-->

        <!--begin::Items-->
        <div class="mt-5">
            @foreach ($topSellingItems as $topSellingItem)
            <!--begin::Item-->
            <div class="d-flex align-items-center justify-content-between mb-5">
                <!--begin::Section-->
                <div class="d-flex align-items-center mr-2">
                    <!--begin::Symbol-->
                    <div class="symbol symbol-50 mr-3 symbol-light-success">
                        <div class="symbol-label">
                            {{ strToUpper(substr($topSellingItem->name, 0, 3)) }}
                        </div>
                    </div>
                    <!--end::Symbol-->

                    <!--begin::Title-->
                    <div>
                        <span class="font-size-h6 text-dark-75 primary font-weight-bolder">{{ $topSellingItem->name }}</span>
                        <div class="font-size-sm text-muted font-weight-bold mt-1">{{ $topSellingItem->generic_name }}</div>
                    </div>
                    <!--end::Title-->
                </div>
                <!--end::Section-->

                <!--begin::Label-->
                <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-base">
                    @money($topSellingItem->cartItems->sum('gross_profit') ?? 0, 'PHP')
                </div>
                <!--end::Label-->
            </div>
            @endforeach
            <!--end::Item-->
        </div>

    </div>
    <!--end::Body-->
</div>
<!--end::Mixed Widget 15-->