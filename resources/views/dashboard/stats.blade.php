<div class="col card card-custom card-stretch gutter-b">
    <!--begin::Stats-->
    <div class="bg-white card-rounded flex-grow-1 py-5">
        <!--begin::Row-->
        <div class="font-size-h3 font-weight-bold text-align-center ml-5">Sales Summary</div>

        <div class="col m-0">
            <div class="col px-6 py-6 d-flex justify-content-between align-items-center sales">
                <div class="font-size-lg text-muted font-weight-bold"><a
                    href="{{ route('reports.receipts', ['filter' => request()->filter]) }}">Gross
                    Sales</a></div>
                <div class="font-size-h5 font-weight-bolder light-border">@money($totalSales
                    ?? 0, 'PHP')</div>
            </div>
            <div class="col px-6 py-6 d-flex justify-content-between align-items-center sales">
                <div class="font-size-lg text-muted font-weight-bold"><a
                    href="{{ route('reports.discounts', ['filter' => request()->filter]) }}">Discount</a></div>
                <div class="font-size-h5 font-weight-bolder">@money($cartItems->sum('discount')
                    ?? 0, 'PHP')</div>
            </div>
            <div class="col px-6 py-6 d-flex justify-content-between align-items-center sales">
                <div class="font-size-lg text-muted font-weight-bold"><a
                    href="{{ route('reports.salesByItem', ['filter' => request()->filter]) }}">Cost Of
                    Sales</a></div>
                <div class="font-size-h5 font-weight-bolder">@money($costOfSales
                    ?? 0, 'PHP')</div>
            </div>
            <div class="col px-6 py-6 d-flex justify-content-between align-items-center sales">
                <div class="font-size-lg text-muted font-weight-bold"><a
                    href="{{ route('reports.salesByItem', ['filter' => request()->filter]) }}">Gross
                    Profit</a></div>
                <div class="font-size-h5 font-weight-bolder">@money($grossProfit
                    ?? 0, 'PHP')</div>
            </div>
            <div class="col px-6 py-6 d-flex justify-content-between align-items-center sales">
                <div class="font-size-lg text-muted font-weight-bold"><a
                    href="{{ route('reports.taxes', ['filter' => request()->filter]) }}">Vatable Sales</a></div>
                <div class="font-size-h5 font-weight-bolder">@money($vatableSales
                    ?? 0, 'PHP')</div>
            </div>
            <div class="col px-6 py-6 d-flex justify-content-between align-items-center sales">
                <div class="font-size-lg text-muted font-weight-bold"><a
                    href="{{ route('reports.taxes', ['filter' => request()->filter]) }}">Output VAT</a></div>
                <div class="font-size-h5 font-weight-bolder">@money($vatAmount
                    ?? 0, 'PHP')</div>
            </div>
            <div class="col px-6 py-6 d-flex justify-content-between align-items-center sales">
                <div class="font-size-lg text-muted font-weight-bold"><a
                    href="{{ route('reports.expenses', ['filter' => request()->filter]) }}">Refunds</a></div>
                <div class="font-size-h5 font-weight-bolder">@money($expenses
                    ?? 0, 'PHP')</div>
            </div>
            <div class="col px-6 py-6 d-flex justify-content-between align-items-center sales">
                <div class="font-size-lg text-muted font-weight-bold">Net Sales</div>
                <div class="font-size-h5 font-weight-bolder">@money($netSales
                    ?? 0, 'PHP')</div>
            </div>
        </div>
    </div>
    <!--end::Stats-->
</div>
