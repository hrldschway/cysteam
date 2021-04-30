<div class="col card card-custom card-stretch gutter-b">
    <!--begin::Stats-->
    <div class="bg-white card-rounded flex-grow-1 py-5">
        <!--begin::Row-->
        <div class="font-size-h3 font-weight-bold text-align-center ml-2">Sales Summary</div>

        <div class="col m-0">
            <div class="col px-0 py-3 d-flex flex-column justify-content-between sales">
                <div class="font-size-lg text-muted font-weight-bold">
                    <a href="{{ route('reports.receipts', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}">Gross Sales</a>
                </div>
                <div class="font-size-h5 font-weight-bolder light-border">@money($grossAmount ?? 0, 'PHP')</div>
            </div>
            <div class="col px-0 py-3 d-flex flex-column justify-content-between sales">
                <div class="font-size-lg text-muted font-weight-bold">
                    <a href="{{ route('reports.discounts', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}">Discount</a></div>
                    <div class="font-size-h5 font-weight-bolder">@money($discount ?? 0, 'PHP')</div>
            </div>
            <div class="col px-0 py-3 d-flex justify-content-between flex-column sales">
                <div class="font-size-lg text-muted font-weight-bold">
                    <a href="{{ route('reports.expenses', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}">Refunds</a></div>
                    <div class="font-size-h5 font-weight-bolder">@money($refunds ?? 0, 'PHP')</div>
            </div> 
            <div class="col px-0 py-3 d-flex justify-content-between flex-column sales mt-6">
                <div class="font-size-lg text-muted font-weight-bold">Net Sales</div>
                <div class="font-size-h5 font-weight-bolder">@money($grossAmount - $discount
                    ?? 0, 'PHP')</div>
            </div>
            <div class="col px-0 py-3 d-flex justify-content-between flex-column sales">
                <div class="font-size-lg text-muted font-weight-bold"><a
                    href="{{ route('reports.salesByItem', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}">Cost Of
                    Sales</a></div>
                <div class="font-size-h5 font-weight-bolder">@money($costOfSales
                    ?? 0, 'PHP')</div>
            </div>
            <div class="col px-0 py-3 d-flex justify-content-between flex-column sales">
                <div class="font-size-lg text-muted font-weight-bold"><a
                    href="{{ route('reports.salesByItem', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}">Gross
                    Profit</a></div>
                <div class="font-size-h5 font-weight-bolder">@money($grossProfit
                    ?? 0, 'PHP')</div>
            </div>
            <div class="col px-0 py-3 d-flex justify-content-between flex-column sales mt-6">
                <div class="font-size-lg text-muted font-weight-bold"><a
                    href="{{ route('reports.taxes', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}">Vatable Sales</a></div>
                <div class="font-size-h5 font-weight-bolder">@money($vatableSales
                    ?? 0, 'PHP')</div>
            </div>
            <div class="col px-0 py-3 d-flex justify-content-between flex-column sales">
                <div class="font-size-lg text-muted font-weight-bold"><a
                    href="{{ route('reports.taxes', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}">Output VAT</a></div>
                <div class="font-size-h5 font-weight-bolder">@money($vatAmount
                    ?? 0, 'PHP')</div>
            </div>
        </div>
    </div>
    <!--end::Stats-->
</div>
