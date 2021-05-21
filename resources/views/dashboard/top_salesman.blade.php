<!--begin::Mixed Widget 15-->
<div class="card card-custom gutter-b card-stretch">
    <div class="card-header align-items-center border-0 mt-4">
        <h3 class="card-title align-items-start flex-column">
            <span class="font-weight-bolder text-dark">Top 5 Salesperson</span>
        </h3>
    </div>

    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body ">
        <!--begin::Items-->
        <div>
            @foreach ($topSalespersons as $topSalesperson)
            <!--begin::Item-->
            <div class="d-flex align-items-center mb-5">
                <!--begin::Section-->
                <div class="d-flex align-items-center mr-2">
                    <!--begin::Symbol-->
                    <div class="symbol symbol-50 mr-3 symbol-light-success">
                        <div class="symbol-label">
                            {{ strToUpper(substr($topSalesperson->name, 0, 3)) }}
                        </div>
                    </div>
                    <!--end::Symbol-->

                    <!--begin::Title-->
                    <div>
                        <span class="font-size-h6 text-dark-75 primary font-weight-bolder">{{ $topSalesperson->name }}</span>
                    </div>
                    <!--end::Title-->
                </div>
                <!--end::Section-->

                <!--begin::Label-->
                <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-base">
                    @php
                        if ($filter == 'range') {
                            $salesmanSales = $topSalesperson->sales()->whereDate('created_at', '>=' , request()->start)
                                            ->whereDate('created_at', '<=' , request()->end)->get();
                        } else {
                            $salesmanSales = $topSalesperson->sales()->whereDate('created_at', Carbon\Carbon::now())->get();
                        }
                    
                        echo money($salesmanSales->sum('gross_profit') ?? 0, 'PHP');
                    @endphp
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