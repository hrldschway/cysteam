<div class="card card-custom bg-radial-gradient-success gutter-b card-stretch">
    <!--begin::Header-->
    <div class="card-header border-0 py-5">
        <h3 class="card-title font-weight-bolder text-white">Sales by Payment</h3>
    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body d-flex flex-column p-0">
        <!--begin::Chart-->
        <div id="kt_mixed_widget_4_chart" style="height: 200px"></div>
        <!--end::Chart-->

        <!--begin::Stats-->
        <div class="card-spacer bg-white card-rounded flex-grow-1">
            <!--begin::Row-->
            <div class="row m-0">
                <div class="col px-8 py-6 mr-8">
                    <div class="font-size-sm text-muted font-weight-bold">Cash</div>
                    <div class="font-size-h5 font-weight-bolder">@money($cash->sum('gross_sales') ?? 0, 'PHP')</div>
                </div>
                <div class="col px-8 py-6">
                    <div class="font-size-sm text-muted font-weight-bold">Credit</div>
                    <div class="font-size-h5 font-weight-bolder">@money($credit->sum('gross_sales') ?? 0, 'PHP')</div>
                </div>
            </div>
            <!--end::Row-->
            <!--begin::Row-->
            <div class="row m-0">
                <div class="col px-8 py-6 mr-8">
                    <div class="font-size-sm text-muted font-weight-bold">Trucking</div>
                    <div class="font-size-h5 font-weight-bolder">@money($trucking->sum('gross_sales') ?? 0, 'PHP')</div>
                </div>
                <div class="col px-8 py-6">
                    <div class="font-size-sm text-muted font-weight-bold">Total Gross Sales</div>
                    <div class="font-size-h5 font-weight-bolder">@money($grossSales ?? 0, 'PHP')</div>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Stats-->
    </div>
    <!--end::Body-->
</div>