<div class="card">
    <div class="card-body">
        {{-- Supplier --}}
        <div class="form-group row">
            <label for="" class="col-md-4 col-form-label font-weight-bolder text-md-right">Supplier:</label>

            <div class="col-md-8">
                <select name="" class="form-control clearable-searchable-select @error('') is-invalid @enderror"
                    data-placeholder="Select supplier.">
                    <option value=""></option>
                    <option value="">
                    </option>
                </select>

                @error('')
                <span class="invalid-feedback d-block" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
        </div>
        {{-- Supplier --}}
        {{-- Name --}}
        <div class="form-group row m-0">
            <label for="name" class="col-md-4 col-form-label font-weight-bolder text-md-right">Name:</label>

            <div class="col-md-8">
                <div class="form-control border-0">
                    <a href="#">
                        Supplier Name
                    </a>
                    <input type="hidden" name="" value="">
                </div>
            </div>
        </div>
        {{-- Name --}}

        {{-- TIN --}}
        <div class="form-group row m-0">
            <label for="TIN" class="col-md-4 col-form-label font-weight-bolder text-md-right">TIN:</label>

            <div class="col-md-8">
                <div class="form-control border-0">
                    124456
                    <input type="hidden" name="" value="">
                </div>
            </div>
        </div>
        {{-- TIN --}}

        {{-- Withholding tax --}}
        <div class="form-group row m-0">
            <label for="withholding_tax" class="col-md-4 col-form-label font-weight-bolder text-md-right">Withholding tax:</label>

            <div class="col-md-8">
                <div class="form-control border-0">
                    0.00
                    <input type="hidden" name="" value="">
                </div>
            </div>
        </div>
        {{-- Withholding tax --}}

        {{-- VAT Type --}}
        <div class="form-group row m-0">
            <label for="vat_type" class="col-md-4 col-form-label font-weight-bolder text-md-right">VAT Type:</label>

            <div class="col-md-8">
                <div class="form-control border-0">
                    Vat type Sample
                    <input type="hidden" name="" value="">
                </div>
            </div>
        </div>
        {{-- VAT Type --}}

        {{-- Total Payable --}}
        <div class="form-group row m-0">
            <label for="total_payable" class="col-md-4 col-form-label font-weight-bolder text-md-right">Total Payable:</label>

            <div class="col-md-8">
                <div class="form-control border-0">
                    Php 100,000.00
                    <input type="hidden" name="" value="">
                </div>
            </div>
        </div>
        {{-- Total Payable --}}
    </div>
</div>
<div class="card mt-2 mb-5">
    <div class="card-body">
        <div class="col-md-5">
            <label class="font-weight-bolder text-lg text-success">Payment Information</label>
        </div>
        {{-- Total Payable going to pay--}}
        <div class="form-group row m-0">
            <label for="total_payable" class="col-md-4 col-form-label font-weight-bolder text-md-right">Total Amount:</label>

            <div class="col-md-8">
                <div class="form-control border-0">
                    Php 100,000.00
                    <input type="hidden" name="" value="">
                </div>
            </div>
        </div>
        {{-- Total Payable going to pay --}}
        {{-- Amount --}}
        <div class="form-group row">
            <label class="font-weight-bolder col-4 mt-2 text-right"> Amount:</label>
            <div class="col-8">
                <input  name="" type="text" 
                    class="form-control @error('') is-invalid  @enderror" 
                    placeholder="Enter Amount.">
                @error('')
                    <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
        {{-- Amount --}}
        {{-- Payment Type --}}
        <div class="form-group row">
            <label for="mode_of_payment" class="col-md-4 col-form-label font-weight-bolder text-md-right">Mode of Payment:</label>
            <div class="col-md-8 radio-inline">
                <label class="radio">
                    <input type="radio" class="form-check-input" id="mode_of_payment" name="mode_of_payment"
                        value="" />
                    <span></span>Cash
                </label>

                <label class="radio">
                    <input type="radio" class="form-check-input" id="mode_of_payment" name="mode_of_payment"
                        value="" />
                    <span></span>Check
                </label>

                <label class="radio">
                    <input type="radio" class="form-check-input" id="mode_of_payment" name="mode_of_payment"
                        value="" />
                    <span></span>Online
                </label>
            </div>
        </div>
        {{-- Mode of Payment --}}

        {{-- Bank --}}
        <div class="form-group row">
            <label for="bank" class="col-md-4 col-form-label font-weight-bolder text-md-right">Bank Name:</label>
            <div class="col-md-8">
                <input type="text" id="bank" class="form-control @error('bank') is-invalid @enderror" name="bank"
                    value="{{ old('bank') }}" placeholder="Bank" autofocus>

                @error('bank')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
        </div>
        {{-- Bank --}}

        {{-- Check Number --}}
        <div class="form-group row">
            <label for="check_number" class="col-md-4 col-form-label font-weight-bolder text-md-right">Check Number:</label>
            <div class="col-md-8">
                <input type="text" id="check_number" class="form-control @error('bank') is-invalid @enderror"
                    name="check_number" value="{{ old('check_number') }}" placeholder="Check Number" autofocus>

                @error('check_number')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
        </div>
        {{-- Check Number --}}

        {{-- Reference --}}
        <div class="form-group row">
            <label for="reference" class="col-md-4 col-form-label font-weight-bolder text-md-right">Reference:</label>
            <div class="col-md-8">
                <input type="text" id="reference" class="form-control @error('bank') is-invalid @enderror"
                    name="reference" value="{{ old('reference') }}" placeholder="Reference" autofocus>

                @error('reference')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
        </div>
        {{-- Reference --}}
    </div>
</div>
