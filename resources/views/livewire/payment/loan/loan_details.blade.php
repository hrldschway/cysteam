<div class="card card-custom">
	<!--begin::Body-->
	<div class="card-body">
		<!--begin::Section-->
		<div class="d-flex align-items-center">
			<!--begin::Info-->
			<div class="d-flex flex-column mr-auto">
				<!--begin: Title-->
				<a href="{{ route('loans.show', [$loan->id]) }}" target="_blank" class="card-title text-hover-primary font-weight-bolder font-size-h5 text-dark mb-1">{{ $loan->loan_number }}</a>
				<span class="text-muted font-weight-bold">Loan Number</span>
			</div>
			<!--end::Info-->
			
		</div>
		<div class="">
			<h4 class="mt-7">{{ ($amortizationSchedule) ? $amortizationSchedule->due_date : '' }}</h4>
			<div class="text-muted font-weight-bold mb-7 ">Amortization Due Date</div>
			<!--begin: Item-->
			<div class="mr-12 mb-4">
				<span class="text-muted mb-4">Principal Balance</span>
				<div class="font-weight-bolder font-size-h5 pt-1">@money($principalBalance, 'PHP')</div>
				<div class="d-flex align-items-center pt-2">
					<div class="progress progress-xs mt-2 mb-2 w-100">
						<div class="progress-bar bg-warning" role="progressbar" style="width: {{ ($totalPrincipalPayment / $loan->amount) * 100 }}%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
					</div>
					<span class="ml-3 font-weight-bolder">{{ number_format(($totalPrincipalPayment / $loan->amount) * 100, 2) }}%</span>
				</div>
			</div>
			<div class="mr-12 mb-4">
				<span class="text-muted mb-4">Interest Balance</span>
				<div class="font-weight-bolder font-size-h5 pt-1">@money($interestBalance, 'PHP')</div>
				<div class="d-flex align-items-center pt-2">
					<div class="progress progress-xs mt-2 mb-2 w-100">
						<div class="progress-bar bg-warning" role="progressbar" style="width: {{ floatval($loan->total_interest) > 0 ? number_format(($totalInterestPayment / $loan->total_interest) * 100, 2) : 0 }}%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
					</div>
					<span class="ml-3 font-weight-bolder">{{ floatval($loan->total_interest) > 0 ? number_format(($totalInterestPayment / $loan->total_interest) * 100, 2) : 0 }}%</span>
				</div>
			</div>
			<div class="mr-12 mb-4">
				<span class="text-muted mb-4">Vat Balance</span>
				<div class="font-weight-bolder font-size-h5 pt-1">@money($vatBalance, 'PHP')</div>
				<div class="d-flex align-items-center pt-2">
					<div class="progress progress-xs mt-2 mb-2 w-100">
						<div class="progress-bar bg-warning" role="progressbar" style="width: {{ floatval($loan->total_vat) > 0 ? ($totalVatPayment / $loan->total_vat) * 100 : 0 }}%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
					</div>
					<span class="ml-3 font-weight-bolder">{{ floatval($loan->total_vat) > 0 ? number_format(($totalVatPayment / $loan->total_vat) * 100, 2) : 0 }}%</span>
				</div>
			</div>
		</div>
		<!--end::Blog-->
	</div>
	<!--end::Body-->
</div>