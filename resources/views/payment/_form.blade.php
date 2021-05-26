{{-- Use Wallet --}}
<div class="form-group row">
    <div class="col-4"></div>
    <div class="col-7 flex align-items-center">
        <input class="h-7 w-7" type="checkbox">
        <div class="flex-column justify-content-center ml-3">
           <div class="font-weight-bolder">Use Wallet</div>
           <div class="font-weight-bold text-muted">₱ 1,000.00</div>
        </div>
    </div>
</div>
{{-- Use Wallet --}}

{{-- Amount --}}
<div class="form-group row">
    <label for="amount" class="col-md-4 col-form-label text-md-right">Amount:</label>
    <div class="col-md-6">
        <input type="text" id="amount" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount') }}" placeholder="Amount" autofocus>

        @error('amount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Amount --}}

{{-- Amount to words --}}
<div class="form-group row">
    <label for="amount_to_words" class="col-md-4 col-form-label text-md-right">Amount to words:</label>
    <div class="col-md-6">
        <input type="text" id="amount_to_words" class="form-control @error('amount_to_words') is-invalid @enderror" name="amount_to_words" value="{{ old('amount_to_words') }}" placeholder="Amount to words" autofocus>

        @error('amount_to_words')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Amount to words --}}

{{-- Business Style --}}
<div class="form-group row">
    <label for="business_style" class="col-md-4 col-form-label text-md-right">Business Style:</label>
    <div class="col-md-6">
        <input type="text" id="business_style" class="form-control @error('business_style') is-invalid @enderror" name="business_style" value="{{ old('business_style') }}" placeholder="Business Style" autofocus>

        @error('business_style')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Business Style --}}

{{-- Payment For --}}
<div class="form-group row">
    <label for="payment_for" class="col-md-4 col-form-label text-md-right">Payment For:</label>
    <div class="col-md-6">
        <input type="text" id="payment_for" class="form-control @error('payment_for') is-invalid @enderror" name="payment_for" value="{{ old('payment_for') }}" placeholder="Payment For" autofocus>

        @error('payment_for')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Payment For --}}

{{-- Payment Type --}}
<div class="form-group row">
    <label for="payment_type" class="col-md-4 col-form-label text-md-right">Payment Type:</label>
    <div class="col-md-6 radio-inline">
        @foreach ($paymentTypes as $paymentType)
            <label class="radio">
                <input type="radio" class="form-check-input" id="payment_type" name="payment_type" value="{{ $paymentType }}"/>
                <span></span>
                {{ $paymentType }}
            </label>
        @endforeach
    </div>
</div>
{{-- Payment Type --}}

{{-- Bank --}}
<div class="form-group row">
    <label for="bank" class="col-md-4 col-form-label text-md-right">Bank:</label>
    <div class="col-md-6">
        <input type="text" id="bank" class="form-control @error('bank') is-invalid @enderror" name="bank" value="{{ old('bank') }}" placeholder="Bank" autofocus>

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
    <label for="check_number" class="col-md-4 col-form-label text-md-right">Check Number:</label>
    <div class="col-md-6">
        <input type="text" id="check_number" class="form-control @error('bank') is-invalid @enderror" name="check_number" value="{{ old('check_number') }}" placeholder="Check Number" autofocus>

        @error('check_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Check Number --}}

{{-- Date --}}
<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Date:</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker" name="date" value="{{ old('date', date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('date')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Date --}}