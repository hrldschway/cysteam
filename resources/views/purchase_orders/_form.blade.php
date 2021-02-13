<div class="form-group row">
    <label for="terms" class="col-md-4 col-form-label text-md-right">Payment Term:</label>

    <div class="col-md-6">
        <select name="terms" class="form-control @error('terms') is-invalid @enderror" id="terms">
            @foreach ($paymentTerms as $paymentTerm)
                <option value="{{ $paymentTerm }}" {{ (isset($purchaseOrder) && $purchaseOrder->terms == $paymentTerm ? 'selected' : null) }}>({{ str_replace('_', ' ', App\Enums\PaymentTerms::getKey($paymentTerm)) }}) - {{ $paymentTerm }}</option>
            @endforeach
        </select>

        @error('terms')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="mode_of_payment" class="col-md-4 col-form-label text-md-right">Mode Of Payment:</label>

    <div class="col-md-6">
        <select name="mode_of_payment" class="form-control @error('mode_of_payment') is-invalid @enderror" id="mode_of_payment">
            @foreach ($modeOfPayments as $modeOfPayment)
                <option value="{{ $modeOfPayment }}" {{ (isset($purchaseOrder) && $purchaseOrder->mode_of_payment == $modeOfPayment ? 'selected' : null) }}>{{ $modeOfPayment }}</option>
            @endforeach
        </select>

        @error('mode_of_payment')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div id="checkModeOfPayment">
    {{-- Bank --}}
    <div class="form-group row">
        <label for="bank" class="col-md-4 col-form-label text-md-right">Bank:</label>

        <div class="col-md-6">
            <input id="bank" type="text" class="form-control text-right @error('bank') is-invalid @enderror" name="bank" value="{{ old('bank', $purchaseOrder->bank ?? null) }}" placeholder="Enter bank.">

            @error('bank')
                <span class="invalid-feedback mr-2" role="alert">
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
            <input id="check_number" type="text" class="form-control text-right @error('check_number') is-invalid @enderror" name="check_number" value="{{ old('check_number', $purchaseOrder->check_number ?? null) }}" placeholder="Enter check number.">

            @error('check_number')
                <span class="invalid-feedback mr-2" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    {{-- Check Number --}}
</div>

<div class="form-group row">
    <label for="due_date_at" class="col-md-4 col-form-label text-md-right">Due Date:</label>

    <div class="col-md-6">
        <input name="due_date_at" type="date" value="{{ old('due_date_at', $purchaseOrder->due_date_at ?? date('Y-m-d')) }}" class="form-control form-control-solid datetimepicker-input" placeholder="Select date &amp; time">

        @error('due_date_at')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="account_type" class="col-md-4 col-form-label text-md-right">Payment Term:</label>

    <div class="col-md-6">
        <select name="account_type" class="form-control @error('account_type') is-invalid @enderror" id="account_type">
            @foreach ($accountTypes as $accountType)
                <option value="{{ $accountType }}" {{ (isset($purchaseOrder->payable) && $purchaseOrder->payable->account_type == $accountType ? 'selected' : null) }}>{{ $accountType }}</option>
            @endforeach
        </select>

        @error('account_type')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="expected_delivery_at" class="col-md-4 col-form-label text-md-right">Expected Delivery:</label>

    <div class="col-md-6">
        <input name="expected_delivery_at" type="date" value="{{ old('expected_delivery_at', $purchaseOrder->expected_delivery_at ?? date('Y-m-d')) }}" class="form-control form-control-solid datetimepicker-input" placeholder="Select date &amp; time">

        @error('expected_delivery_at')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

@if($purchaseOrder && $purchaseOrder->state == $purchaseOrderStates['COMPLETED'])
    {{-- Is Paid --}}
    <div class="form-group row">
        <div class="col-md-6 offset-md-4">
            <div class="form-check">
                <input type="hidden" name="is_paid" value="0">
                <input class="form-check-input" id="is_paid" type="checkbox" name="is_paid" value="1" @if(old('is_paid', $purchaseOrder->is_paid ?? 0)) checked @endif>
                <label class="form-check-label" for="is_paid">
                    Paid
                </label>
            </div>
        </div>
    </div>
    {{-- Is Paid --}}
@endif

<script>
    $('#mode_of_payment').on("change", function (e) {
        showCheckForm();
    });

    showCheckForm();

    function showCheckForm()
    {
        let selectedModeOfPayment = $('#mode_of_payment').val();
        if(selectedModeOfPayment == "{{ App\Enums\PurchaseOrderModeOfPayment::CASH() }}") {
            $('#checkModeOfPayment').hide();
        } else {
            $('#checkModeOfPayment').show();
        }
    }
</script>