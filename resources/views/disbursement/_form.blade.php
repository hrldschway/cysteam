<div class="card">
    <div class="card-body">
        {{-- Supplier --}}
        <div class="form-group row">
            <label for="" class="col-md-4 col-form-label font-weight-bolder text-md-right">Supplier:</label>

            <div class="col-md-8">
                <select id="partner" name="partner_id" class="form-control"></select>
            </div>
        </div>
        {{-- Supplier --}}
		<div class="supplier-wrapper" style="display: none">
			{{-- Name --}}
			<div class="form-group row m-0">
				<label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

				<div class="col-md-8">
					<div class="form-control border-0">
						<span class="supplier-name"></span>
					</div>
				</div>
			</div>
			{{-- Name --}}

			{{-- TIN --}}
			<div class="form-group row m-0">
				<label for="TIN" class="col-md-4 col-form-label text-md-right">TIN:</label>

				<div class="col-md-8">
					<div class="form-control border-0 supplier-tin"></div>
				</div>
			</div>
			{{-- TIN --}}

			{{-- Withholding tax --}}
			<div class="form-group row m-0">
				<label for="withholding_tax" class="col-md-4 col-form-label text-md-right">Withholding tax:</label>

				<div class="col-md-8">
					<div class="form-control border-0 supplier-withholding-tax"></div>
				</div>
			</div>
			{{-- Withholding tax --}}

			{{-- VAT Type --}}
			<div class="form-group row m-0">
				<label for="vat_type" class="col-md-4 col-form-label text-md-right">VAT Type:</label>

				<div class="col-md-8">
					<div class="form-control border-0 supplier-vat-type"></div>
				</div>
			</div>
			{{-- VAT Type --}}

			{{-- Total Payable --}}
			<div class="form-group row m-0">
				<label for="total_payable" class="col-md-4 col-form-label text-md-right">Total Payable:</label>

				<div class="col-md-8">
					<div class="form-control border-0 supplier-total-payable"></div>
				</div>
			</div>
			{{-- Total Payable --}}
		</div>
    </div>
</div>

<div class="card mt-2 mb-5 supplier-wrapper" style="display: none">
    <div class="card-body">
        <div class="col-md-5">
            <label class="font-weight-bolder text-lg">Payment</label>
        </div>
        {{-- Total Payable going to pay--}}
        <div class="form-group row m-0 mb-5">
            <label for="total_payable" class="col-md-4 col-form-label font-weight-bolder text-md-right">Total Amount:</label>

            <div class="col-md-8">
                <div class="form-control border-0">
                    <span class="total-payable-display">0</span>
                    <input type="hidden" id="total-payable" name="total-payable" value="0">

					<span class="invalid-feedback error-payableTransactions error-msg-wrapper" role="alert" style="display: none">
						<strong></strong>
					</span>
                </div>
            </div>
        </div>
        {{-- Total Payable going to pay --}}

        {{-- Amount --}}
        <div class="form-group row">
            <label class="col-4 mt-2 text-right"> Amount:</label>
            <div class="col-8">
                <input id="amount" name="amount" type="text" class="amount form-control @error('') is-invalid  @enderror" placeholder="Enter Amount.">

				<span class="invalid-feedback error-amount error-msg-wrapper" role="alert" style="display: none">
					<strong></strong>
				</span>
            </div>
        </div>
        {{-- Amount --}}

        {{-- Payment Type --}}
        <div class="form-group row">
            <label for="mode_of_payment" class="col-md-4 col-form-label text-md-right">Mode of Payment:</label>
            <div class="col-md-8 radio-inline">
				<select class="form-control" name="mode_of_payment" id="mode_of_payment">
					<option value="Cash">Cash</option>
					<option value="Check">Check</option>
					<option value="Online">Online</option>
				</select>
            </div>
        </div>
        {{-- Mode of Payment --}}

        {{-- Petty Cash --}}
        @if ($pettyCashes->isNotEmpty())
            <div class="form-group row">
                <label for="petty_cash" class="col-md-4 col-form-label text-md-right">Petty Cash:</label>

                <div class="col-md-8 radio-inline">
                    <select name="petty_cash" class="form-control petty_cash" id="petty_cash">
                        <option value=""></option>
                        @foreach ($pettyCashes as $pettyCash)
                            <option value="{{ $pettyCash->id }}">
                                {{ $pettyCash->description }} (Remaining Amount: @money($pettyCash->difference ?? 0, 'PHP'))
                            </option>
                        @endforeach
                    </select>

                    @error('petty_cash')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        @endif
        {{-- Petty Cash --}}

        {{-- Bank --}}
        <div class="form-group row bank-wrapper" style="display: none">
            <label for="bank" class="col-md-4 col-form-label text-md-right">Bank Name:</label>
            <div class="col-md-8">
                <input type="text" id="bank_name" class="form-control @error('bank') is-invalid @enderror" name="bank" value="{{ old('bank') }}" placeholder="Bank" autofocus>
            </div>
        </div>
        {{-- Bank --}}

        {{-- Check Number --}}
        <div class="form-group row bank-wrapper" style="display: none">
            <label for="check_number" class="col-md-4 col-form-label text-md-right">Check Number:</label>
            <div class="col-md-8">
                <input type="text" id="check_number" class="form-control" name="check_number" value="{{ old('check_number') }}" placeholder="Check Number" autofocus>
            </div>
        </div>
        {{-- Check Number --}}

        {{-- Particulars --}}
        <div class="form-group row">
            <label for="particulars" class="col-md-4 col-form-label text-md-right">Particulars:</label>
            <div class="col-md-8">
                <input type="text" id="particulars" class="form-control" name="particulars" value="{{ old('particulars') }}" placeholder="Particulars" autofocus>
            </div>
        </div>
        {{-- Particulars --}}

        {{-- Reference --}}
        <div class="form-group row">
            <label for="reference" class="col-md-4 col-form-label text-md-right">Reference:</label>
            <div class="col-md-8">
                <input type="text" id="reference" class="form-control" name="reference" value="{{ old('reference') }}" placeholder="Reference" autofocus>
            </div>
        </div>
        {{-- Reference --}}

		{{-- Remarks --}}
        <div class="form-group row">
            <label for="remarks" class="col-md-4 col-form-label text-md-right">Remarks:</label>
            <div class="col-md-8">
                <textarea id="remarks" class="form-control"></textarea>
            </div>
        </div>
        {{-- Remarks --}}

    </div>
</div>


<div class="form-group row mb-0 mt-5 supplier-wrapper" style="display: none">
	<div class="col-md-8 offset-md-4 d-flex justify-content-end">
		<button type="button" class="btn btn-primary btn-create-disbursement">
			Create Disbursement
		</button>
	</div>
</div>





