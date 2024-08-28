@if ($principal_amount > ($this->collectionTransaction->principal_balance - $totalPrincipalAmountPaid))
	<div class="card card-custom bg-warning gutter-b bt-5 principal-balance-warning">
		<div class="card-body">
			<div class="d-flex align-items-center">
				<div class="d-flex flex-column">
					<span class="text-dark mb-1 font-size-lg font-weight-bolder">
						<i class="fas fa-exclamation-triangle text-dark"></i> Excess Payment Detected: Principal
					</span>
				</div>
			</div>
			<p class="text-dark-75 font-size-lg font-weight-normal text-primary mb-0">
				You're paying back a sum that exceeds the principal balance indicated in
				your amortization schedule. Once this payment is processed, the upcoming 
				amortization principal balance will be recalculated to reflect this adjustment automatically.
			</p>
		</div>
	</div>
@endif

@if ($interest_amount > ($this->collectionTransaction->interest_balance - $totalInterestAmountPaid))
	<div class="card card-custom bg-warning gutter-b bt-5 principal-balance-warning">
		<div class="card-body">
			<div class="d-flex align-items-center">
				<div class="d-flex flex-column">
					<span class="text-dark mb-1 font-size-lg font-weight-bolder">
						<i class="fas fa-exclamation-triangle text-dark"></i> Excess Payment Detected: Interest
					</span>
				</div>
			</div>
			<p class="text-dark-75 font-size-lg font-weight-normal text-primary mb-0">
				You're paying back a sum that exceeds the interest balance indicated in
				your amortization schedule. Once this payment is processed, the upcoming
				amortization interest balance will be recalculated to reflect this adjustment automatically.
			</p>
		</div>
	</div>
@endif
