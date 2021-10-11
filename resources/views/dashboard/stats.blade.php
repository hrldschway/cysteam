<div class="bg-light-warning p-8 rounded-xl flex-grow-1">
	<div class="d-flex align-items-center mb-5">
		<div>
			<div class="font-size-sm font-weight-bold">@money($grossAmount ?? 0, 'PHP')</div>
			<div class="font-size-sm text-muted">Gross Sales</div>
		</div>
	</div>

	<div class="d-flex align-items-center mb-5">
		<div>
			<div class="font-size-sm font-weight-bold">@money($discount ?? 0, 'PHP')</div>
			<div class="font-size-sm text-muted">Discount</div>
		</div>
	</div>

	<div class="d-flex align-items-center mb-5">
		<div>
			<div class="font-size-sm font-weight-bold">@money($refunds ?? 0, 'PHP')</div>
			<div class="font-size-sm text-muted">Refunds</div>
		</div>
	</div>

	<div class="d-flex align-items-center mb-5">
		<div>
			<div class="font-size-sm font-weight-bold">@money($grossAmount - $discount  ?? 0, 'PHP')</div>
			<div class="font-size-sm text-muted">Net Sales</div>
		</div>
	</div>

	<div class="d-flex align-items-center mb-5">
		<div>
			<div class="font-size-sm font-weight-bold">@money($costOfSales  ?? 0, 'PHP')</div>
			<div class="font-size-sm text-muted">Cost Of Sales</div>
		</div>
	</div>

	<div class="d-flex align-items-center mb-5">
		<div>
			<div class="font-size-sm font-weight-bold">@money($grossProfit  ?? 0, 'PHP')</div>
			<div class="font-size-sm text-muted">Gross Profit</div>
		</div>
	</div>

	<div class="d-flex align-items-center mb-5">
		<div>
			<div class="font-size-sm font-weight-bold">@money($vatableSales  ?? 0, 'PHP')</div>
			<div class="font-size-sm text-muted">Vatable Sales</div>
		</div>
	</div>

	<div class="d-flex align-items-center mb-5">
		<div>
			<div class="font-size-sm font-weight-bold">@money($vatAmount  ?? 0, 'PHP')</div>
			<div class="font-size-sm text-muted">Output VAT</div>
		</div>
	</div>
</div>


{{-- 
<div class="col card card-custom card-stretch gutter-b bg-light-warning p-4 rounded-xl">
    <div class="col m-0">
        <div class=" px-0 d-flex flex-column justify-content-between sales">
            <div class="font-size-h6 font-weight-normal">@money($grossAmount ?? 0, 'PHP')</div>
            <div class="font-size-lg font-weight-bold">
                <a href="{{ route('receipts.index', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" class="text-muted">Gross Sales</a>
            </div>
        </div>
        <div class="col px-0 d-flex flex-column justify-content-between sales">
                <div class="font-size-h6 font-weight-normal">@money($discount ?? 0, 'PHP')</div>
                <div class="font-size-lg font-weight-bold">
                <a href="{{ route('reports.discounts', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" class="text-muted">Discount</a>
            </div>
        </div>
        <div class="col px-0 d-flex justify-content-between flex-column sales">
            <div class="font-size-h6 font-weight-normal">@money($refunds ?? 0, 'PHP')</div>
            <div class="font-size-lg font-weight-bold">
                <a href="{{ route('reports.refunds', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" class="text-muted">Refunds</a>
            </div>
        </div> 
        <div class="col px-0 d-flex justify-content-between flex-column sales mt-6">
            <div class="font-size-h6 font-weight-normal">@money($grossAmount - $discount ?? 0, 'PHP')</div>
            <div class="font-size-lg font-weight-bold text-muted">Net Sales</div>
        </div>
        <div class="col px-0 d-flex justify-content-between flex-column sales">
            <div class="font-size-h6 font-weight-normal">@money($costOfSales ?? 0, 'PHP')</div>
            <div class="font-size-lg font-weight-bold"><a
                href="{{ route('reports.salesByItem', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" class="text-muted">Cost Of Sales</a>
            </div>
        </div>
        <div class="col px-0 d-flex justify-content-between flex-column sales">
            <div class="font-size-h6 font-weight-normal">@money($grossProfit ?? 0, 'PHP')</div>
            <div class="font-size-lg font-weight-bold"><a
                href="{{ route('reports.salesByItem', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" class="text-muted">Gross Profit</a>
            </div>
        </div>
        <div class="col px-0 d-flex justify-content-between flex-column sales mt-6">
            <div class="font-size-h6 font-weight-normal">@money($vatableSales ?? 0, 'PHP')</div>
            <div class="font-size-lg font-weight-bold"><a
                href="{{ route('reports.taxes', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" class="text-muted">Vatable Sales</a>
            </div>
        </div>
        <div class="col px-0 d-flex justify-content-between flex-column sales">
            <div class="font-size-h6 font-weight-normal">@money($vatAmount ?? 0, 'PHP')</div>
            <div class="font-size-lg font-weight-bold"><a
                href="{{ route('reports.taxes', ['filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" class="text-muted">Output VAT</a>
            </div>
        </div>
    </div>
</div> --}}
