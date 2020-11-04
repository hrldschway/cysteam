@section('content')
<div class="form-group">
    <label for="paymentType">Payment Type <span class="text-danger">*</span></label>
    <select class="form-control" id="paymentType" name="payment_type">
        <option>Cash</option>
        <option>Credit</option>
    </select>
</div>

<div class="form-group">
    <label>Cash Received <span class="text-danger">*</span></label>
    <input type="text" class="form-control jquery-cash" id="cash" name="cash" placeholder="Enter cash received"/>
</div>

<div class="form-group">
    <label>Total Payment</label>
    <p class="form-control-plaintext font-weight-bold p-0">Php <span class="jquery-payable">{{ number_format(($subTotal -  $cart->discount), 2) }}</span></p>
</div>

<div class="form-group">
    <label>Change</label>
    <p class="form-control-plaintext font-weight-bold p-0">Php <span class="jquery-change">00.00</span></p>
</div>
@endsection
