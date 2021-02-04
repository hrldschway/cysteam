<div class="form-group">
    <label for="paymentType">Payment Type <span class="text-danger">*</span></label>
    <select class="form-control" id="paymentType" name="payment_type">
        @foreach($cartPaymentTypes as $paymentType)
            <option value="{{ $paymentType }}">{{ $paymentType }}</option>
        @endforeach
    </select>
</div>

<div class="form-group cash-form-wrapper">
    <label>Cash Received <span class="text-danger">*</span></label>
    <input type="text" class="form-control jquery-cash" id="cash" name="cash" placeholder="Enter cash received" value=""/>
</div>

<div class="form-group">
    <label>Total Payable</label>
    <p class="form-control-plaintext font-weight-bold p-0">
        <span class="">
            @money($payable ?? 0, 'PHP')
        </span>
        <input type="hidden" class="jquery-payable" value="{{ $payable  }}">
    </p>
</div>

<div class="form-group cash-form-wrapper">
    <label>Change</label>
    <p class="form-control-plaintext font-weight-bold p-0">₱ <span class="jquery-change">00.00</span></p>
</div>