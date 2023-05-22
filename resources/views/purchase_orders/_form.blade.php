<div class="form-group row">
    <label for="terms" class="col-md-4 col-form-label text-md-right">Payment Term:</label>

    <div class="col-md-6">
        <select name="terms" class="form-control searchable-select @error('terms') is-invalid @enderror" id="terms">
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

<div class="form-group row">
    <label for="supplier_receipt_type" class="col-md-4 col-form-label text-md-right">Supplier Receipt Type:</label>

    <div class="col-md-6">
        <select name="supplier_receipt_type" class="form-control @error('supplier_receipt_type') is-invalid @enderror searchable-select">
            <option value="{{ null }}">Select supplier receipt type.</option>
            @foreach ($receiptTypes as $receiptType)
                <option value="{{ $receiptType }}" {{ (isset($purchaseOrder) && $purchaseOrder->supplier_receipt_type == $receiptType ? 'selected' : null) }}>{{ $receiptType }}</option>
            @endforeach
        </select>

        @error('supplier_receipt_type')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="supplier_receipt_number" class="col-md-4 col-form-label text-md-right">Supplier Receipt Number:</label>
    <div class="col-md-6">
        <input type="text" id="supplier_receipt_number" class="form-control @error('supplier_receipt_number') is-invalid @enderror" name="supplier_receipt_number" value="{{ old('supplier_receipt_number', $purchaseOrder->supplier_receipt_number) }}" placeholder="Receipt Number" autofocus>

        @error('supplier_receipt_number')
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
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <textarea id="description" placeholder="Enter description." class="form-control @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $purchaseOrder->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Due Date:</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker" name="due_date_at" value="{{ old('due_date_at', isset($purchaseOrder) && $purchaseOrder->due_date_at ? date('m/d/Y', strtotime($purchaseOrder->due_date_at)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('due_date_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Expected Delivery Date:</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker" name="expected_delivery_at" value="{{ old('expected_delivery_at', isset($purchaseOrder) && $purchaseOrder->due_date_at ? date('m/d/Y', strtotime($purchaseOrder->expected_delivery_at)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('expected_delivery_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

@if($purchaseOrder && $purchaseOrder->state == App\Enums\PurchaseOrderState::COMPLETED())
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