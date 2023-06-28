@if ($principal_amount > $amortizationSchedule->principal_amount && $principal_amount <= $loanPrincipalBalance)
	<div class="card card-custom gutter-b bt-5 principal-balance-warning">
		<div class="card-body">
			<div class="d-flex align-items-center">
				<div class="d-flex flex-column flex-grow-1">
					<span class="text-warning mb-1 font-size-lg font-weight-bolder">
						<i class="fas fa-exclamation-triangle text-warning"></i> Warning 
					</span>
				</div>
			</div>
			<div class="pt-3">
				<p class="text-dark-75 font-size-lg font-weight-normal pt-5 mb-2 text-primary">
					You're paying back a sum that exceeds the principal balance indicated in your amortization schedule. Once this payment is processed, the upcoming amortization will be recalculated to reflect this adjustment automatically.
				</p>
			</div>
		</div>
	</div>
@endif
