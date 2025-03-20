@if ($this->collectionTransaction->reference_id && $this->collectionTransaction->extra_parameter == 'Generated Interest' && $this->collectionTransaction->principal_balance == 0)
	<div class="card card-custom mb-5">
		<div class="card-body">
			<div class="d-flex align-items-center">
				<div class="d-flex flex-column flex-grow-1">
					<span class="text-warning mb-1 font-size-lg font-weight-bolder">
						<i class="fas fa-exclamation-triangle text-warning"></i> Attention 
					</span>
				</div>
			</div>
			<div class="pt-3">
				<p class="text-dark-75 font-size-lg font-weight-normal pt-5 mb-2 text-primary">
					This interest was accrued due to a missed payment on the amortization schedule (ID #<a href="{{ route('loans.show', [$loan->id]) }}?loanTabDisplay=amortizations" target="_blank">{{ $this->collectionTransaction->amortizationSchedule->id }}</a>) originally due on 
					<a href="{{ route('loans.show', [$loan->id]) }}?loanTabDisplay=amortizations" target="_blank">{{ $this->collectionTransaction->amortizationSchedule->due_date }}</a>
				</p>

				<p class="text-dark-75 font-size-lg font-weight-normal pt-5 mb-2 text-primary">
					This is the <span class="text-warning">{{ $missedAmoritizationPaymentCount }}</span> time the borrower has failed to pay for this amortization schedule.
				</p>
			</div>
		</div>
	</div>
@endif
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
						<div class="progress-bar bg-warning" role="progressbar" 
							style="width: {{ $loan->amount > 0 ? ($totalPrincipalPayment / $loan->amount) * 100 : 0 }}%;" 
							aria-valuenow="{{ $loan->amount > 0 ? ($totalPrincipalPayment / $loan->amount) * 100 : 0 }}" 
							aria-valuemin="0" 
							aria-valuemax="100"></div>
					</div>
					<span class="ml-3 font-weight-bolder">
						{{ $loan->amount > 0 ? number_format(($totalPrincipalPayment / $loan->amount) * 100, 2) : '0.00' }}%
					</span>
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

@if ($generatedInterests && $this->collectionTransaction->extra_parameter != 'Generated Interest')
	<div class="card card-custom mt-5">
		<div class="card-body">
			<p class="text-lg">Generated interest under this amortization schedule.</p>
			<div class="pt-3">
				<table
					class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
					<thead>
						<tr>
							<th>Transaction</th>
							<th>Due Date</th>
							<th class="text-center">Balance</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($generatedInterests as $generatedInterest)
							<tr>
								<td>{{ "#" . $generatedInterest->id }}</td>
								<td>{{ $generatedInterest->due_date_at->format('m/d/Y') }}</td>
								<td> @money($generatedInterest->balance ?? 0, 'PHP')</td>
							</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		</div>
	</div>
@endif
