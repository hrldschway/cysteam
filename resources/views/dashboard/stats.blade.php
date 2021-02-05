<div class="row">
    {{-- Total Sales --}}
    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($totalSales ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted font-size-sm"><a href="{{ route('reports.receipts', ['filter' => request()->filter]) }}">Total Sales</a></span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
    {{-- Total Sales --}}

    {{-- Cost of Sales --}}
    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($costOfSales ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm"><a href="{{ route('reports.salesByItem', ['filter' => request()->filter]) }}">Cost Of Sales</a></span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
    {{-- Cost of Sales --}}

    {{-- Gross Profit --}}
    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($grossProfit ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm"><a href="{{ route('reports.salesByItem', ['filter' => request()->filter]) }}">Gross Profit</a></span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
    {{-- Gross Profit --}}

    {{-- Expenses --}}
    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($expenses ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm"><a href="{{ route('reports.expenses', ['filter' => request()->filter]) }}">Expenses</a></span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
    {{-- Expenses --}}

    {{-- Vatable Sales --}}
    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($vatableSales ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm"><a href="{{ route('reports.taxes', ['filter' => request()->filter]) }}">Vatable Sales</a></span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
    {{-- Vatable Sales --}}

    {{-- Discount --}}
    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($cartItems->sum('discount') ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm"><a href="{{ route('reports.discounts', ['filter' => request()->filter]) }}">Discount</a></span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
    {{-- Discount --}}

    {{-- Net Sales --}}
    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($netSales ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">Net Sales</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
    {{-- Net Sales --}}

    {{-- Vat Amount --}}
    <div class="col-xl-3">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($vatAmount ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm"><a href="{{ route('reports.taxes', ['filter' => request()->filter]) }}">Vat Amount</a></span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
    {{-- Vat Amount --}}
</div>
