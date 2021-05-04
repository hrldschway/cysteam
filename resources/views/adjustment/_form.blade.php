<div class="form-group row">
    <label for="partner_id" class="col-md-4 col-form-label text-md-right">Customer:</label>
    <label for="partner_id" class="col-md-6 col-form-label pr-7">
        {{-- {{ $customer->name }} --}}
        {{ $customer->company }} 
            @if (!empty($customer->personnel_name))
                - ({{ $customer->personnel_name }}) 
            @elseif (!empty($customer->extension_name))
                - ({{ $customer->extension_name }})
            @endif
    </label>
    <input type="hidden" name="partner_id" value="{{ $customer->id }}">
    <input type="hidden" name="transaction_type" value="Cart">
    <input type="hidden" name="partner_type" value="Customer">
</div>

<div class="form-group row">
    <label for="transaction_id" class="col-md-4 col-form-label text-md-right">Transaction:</label>
    <label for="transaction_id" class="col-md-6 col-form-label pr-7">{{ $cart->reference_number }}</label>
    <input type="hidden" name="transaction_id" value="{{ $cart->id }}">
</div>
