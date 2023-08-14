<div>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Make Repayment</h3>
                </div>

                <div class="card-body">
                    {{-- Customer --}}
                    <div class="form-group row d-flex align-items-center">
                        <label for="name" class="col-md-4 col-form-label text-md-right">Borrower:</label>
                        <a href="{{ route('borrowers.show', $loan->borrower->id) }}"
                            class="col-md-4 col-form-label d-flex flex-col">
                            @switch(1)
                                @case(env('LENDING'))
                                    <span class="text-md font-weight-bolder">
                                        {{ $collection->customer->name }}
                                    </span>
                                    @if ($collection->customer->company)
                                        <span class="text-sm text-muted">
                                            {{ $collection->customer->company }}
                                        </span>
                                    @endif
                                @break

                                @case(env('RETAIL'))
                                    <span class="text-md font-weight-bolder">
                                        {{ $collection->customer->name }}
                                    </span>
                                    @if ($collection->customer->company)
                                        <span class="text-sm text-muted">
                                            {{ $collection->customer->company }}
                                        </span>
                                    @endif
                                @break

                                @default
                                    @if (env('DISTRIBUTOR_POS'))
                                        <span class="text-md font-weight-bolder">
                                            {{ $collection->customer->company }}
                                        </span>
                                        @if ($collection->customer->extension_name)
                                            <span class="text-sm text-muted">
                                                {{ $collection->customer->extension_name }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-md font-weight-bolder">
                                            {{ $collection->customer->personnel_name }}
                                        </span>
                                        @if ($collection->customer->company)
                                            <span class="text-sm text-muted">
                                                {{ $collection->customer->company }}
                                            </span>
                                        @endif
                                    @endif
                            @endswitch
                        </a>
                    </div>
                    {{-- Customer --}}

                    {{-- Outstanding Balance --}}
                    <div class="form-group row">
                        <label for="balance" class="col-md-4 col-form-label text-md-right">Total Amortization Balance:</label>

                        <span class="col-md-6 col-form-label">
                            @money($collectionTransaction->balance ?? 0, 'PHP')
                        </span>
                    </div>
                    {{-- Outstanding Balance --}}

                    <form wire:submit.prevent="savePayment">
                        @csrf

                        @if (session()->has('message'))
                            <div class="alert alert-danger alert-styled-left alert-dismissible">
                                <div>
                                    <button type="button" class="close"
                                        data-dismiss="alert"><span>&times;</span></button>
                                    <span class="text-md">{{ session('message') }}</span>
                                </div>
                            </div>
                        @endif
                        {{-- Principal Amount --}}
						@if ($this->collectionTransaction->extra_parameter != 'Generated Interest')
							<div class="form-group row">
								<label for="principal_amount" class="col-md-4 col-form-label text-md-right">
									Principal Amount:
								</label>
								<div class="col-md-6">
									<input type="text" wire:model.lazy="principal_amount" id="principal_amount" class="form-control text-right" placeholder="Enter principal amount" autocomplete="off" autofocus>

									<div class="d-flex flex-col align-items-end">
										<span class="text-muted text-xs mt-2">
											Amortization Principal Balance: @money($this->collectionTransaction->amortizationSchedule->latest_principal ?? 0, 'PHP')
										</span>
		
										@error('principal_amount')
											<span class="text-warning d-block">
												<strong>{{ $message }}</strong>
											</span>
										@enderror
									</div>
								</div>
							</div>
						@endif
                        {{-- Principal Amount --}}

                        {{-- Interest Amount --}}
                        <div class="form-group row">
                            <label for="interest_amount" class="col-md-4 col-form-label text-md-right">Interest
                                Amount:</label>
                            <div class="col-md-6">
                                <input type="text" wire:model="interest_amount" id="interest_amount" class="form-control text-right" placeholder="Enter interest amount" autocomplete="off" autofocus>

                                <div class="d-flex flex-col align-items-end">
                                    <span class="text-muted text-xs mt-2">
                                        Amortization Interest Balance: @money($this->collectionTransaction->amortizationSchedule->latest_interest ?? 0, 'PHP')
                                    </span>
    
                                    @error('interest_amount')
                                        <span class="text-red-500">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        {{-- Interest Amount --}}

                        {{-- Vat Amount --}}
                        <div class="form-group row">
                            <label for="vat_amount" class="col-md-4 col-form-label text-md-right">Vat Amount:</label>
                            <div class="col-md-6">
                                <input type="text" value="{{ number_format($vat_amount, 2) }}" readonly id="vat_amount" class="form-control text-right" placeholder="Enter VAT amount" autocomplete="off" autofocus>

                                <div class="d-flex flex-col align-items-end">
                                    <span class="text-muted text-xs mt-2">
                                        Amortization Vat Balance: @money($this->collectionTransaction->amortizationSchedule->latest_interest * $this->loan->vat_percentage ?? 0, 'PHP')
                                    </span>
                                    @error('vat_amount')
                                        <span class="text-red-500">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        {{-- Vat Amount --}}

                        {{-- Date --}}
                        <div class="form-group row">
                            <label for="paymentDate" class="col-md-4 col-form-label text-md-right">
                                Payment Date:
                            </label>

                            <div class="col-md-6">
                                <div wire:ignore class="input-group date">
                                    <input id="paymentDate" type="text" class="form-control datepicker field"
                                        name="date" readonly placeholder="Select date" />
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="la la-calendar-check-o"></i>
                                        </span>
                                    </div>
                                </div>
                                @error('payment.date')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Date --}}

                        {{-- Payment Type --}}
                        <div class="form-group row">
                            <label for="payment_type" class="col-md-4 col-form-label text-md-right">Payment
                                Type:</label>
                            <div class="col-md-6 radio-inline">
                                @foreach ($paymentTypes as $paymentType)
                                    <label class="radio">
                                        <input wire:model="payment.payment_type" type="radio" id="payment_type"
                                            value="{{ $paymentType }}" />
                                        <span></span>
                                        {{ $paymentType }}
                                    </label>
                                @endforeach
                            </div>

                            <div class="col-md-6 offset-md-4">
                                @error('payment.payment_type')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Payment Type --}}

                        {{-- Bank --}}
                        <div class="form-group row">
                            <label for="bank" class="col-md-4 col-form-label text-md-right">Bank:</label>
                            <div class="col-md-6">
                                <input wire:model.lazy="payment.bank" type="text" id="bank" class="form-control"
                                    placeholder="Bank" autocomplete="off" autofocus>

                                @error('payment.bank')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Bank --}}

                        {{-- Check Number --}}
                        <div class="form-group row">
                            <label for="check_number" class="col-md-4 col-form-label text-md-right">Check
                                Number:</label>
                            <div class="col-md-6">
                                <input wire:model.lazy="payment.check_number" type="text" id="check_number"
                                    class="form-control" placeholder="Check Number" autocomplete="off" autofocus>

                                @error('payment.check_number')
                                    <span class="text-red-500">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Check Number --}}

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
								@if ($principal_amount > $loanPrincipalBalance)
									<p class="text-danger font-size-lg font-weight-normal pt-5 mb-2 text-primary">
										You can't make this repayment because you're paying back a sum that exceeds the principal balance.
									</p>
								@elseif ($interest_amount && $interest_amount !== $collectionTransaction->amortizationSchedule->latest_interest)
									<p class="text-danger font-size-lg font-weight-normal pt-5 mb-2 text-primary">
										You can't make this repayment because you're entered invalid interest amount.
									</p>
								@elseif ($principal_amount <= $loanPrincipalBalance)
									<button wire:click.prevent="savePayment({{ false }})" class="btn btn-primary py-2 px-4 rounded mr-3" wire:loading.attr="disabled" wire:target="savePayment({{ false }})">
										<div class="d-flex align-items-center">
											<span wire:loading wire:target="savePayment({{ false }})" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
											<span wire:loading wire:target="savePayment({{ false }})">Creating...</span>
										</div>
										<span wire:loading.remove wire:target="savePayment({{ false }})">Create Payment</span>
									</button>

									<button wire:click.prevent="savePayment({{ true }})" class="btn btn-primary py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="savePayment({{ true }})">
										<div class="d-flex align-items-center">
											<span wire:loading wire:target="savePayment({{ true }})" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
											<span wire:loading wire:target="savePayment({{ true }})">Creating...</span>
										</div>
										<span wire:loading.remove wire:target="savePayment({{ true }})">Create and View Cash Receipt</span>
									</button>
								@endif
                                
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
		<div class="col-md-4">
			@include('livewire.payment.loan.principal_balance_warning')
			@include('livewire.payment.loan.loan_details')
		</div>
    </div>
</div>

<script>
	var amortizationPrincipalAmount = {{ $amortizationSchedule->principal_amount}};
    $(document).ready(function() {
        renderDatePicker();
    });

    function renderDatePicker() {
        var arrows;
        arrows = {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
        $(function() {
            $('.datepicker').datepicker({
                todayHighlight: true,
                orientation: "top left",
                templates: arrows
            });
        });

        $('#paymentDate').on('change', function(e) {
            @this.set('payment.date', e.target.value);
        });
    }
</script>
