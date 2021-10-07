{{-- Date --}}
<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Date:</label>

    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker" name="date" value="{{ old('date', isset($inventoryAdjustment) ? date('m/d/Y', strtotime($inventoryAdjustment->date)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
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

{{-- Item --}}
<div class="form-group row">
    <label for="item" class="col-md-4 col-form-label text-md-right">Item:</label>
        <div class="col-md-6">
            <select name="item_id" class="form-control @error('item_id') is-invalid @enderror" id="item_id" @if(Session::has('fromModelId')) {{ 'disabled' }} @endif>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" 
                        @if((isset($inventoryAdjustment) && $inventoryAdjustment->item_id == $item->id) 
                        || (request()->itemId && request()->itemId == $item->id))
                        selected="selected" 
                        @endif>
                        {{ ucwords($item->name) }} @if ($item->brand) - ({{ $item->brand->name ?? "" }}) @endif
                    </option>
                @endforeach
            </select>

            @error('item_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
</div>
{{-- Item --}}

{{-- Adjustment Type --}}
<div class="form-group row">
    <label for="adjustment_type" class="col-md-4 col-form-label text-md-right">Adjustment Type:</label>

    <div class="col-md-6">
        <select name="adjustment_type" class="form-control" data-placeholder="Select a adjustment type.">
            @foreach ($adjustmentTypes as $adjustmentType)
                <option value="{{ $adjustmentType }}" {{ (isset($inventoryAdjustment) && $inventoryAdjustment->adjustment_type == $adjustmentType ? 'selected' : null) }}>{{ ucwords($adjustmentType) }}</option>
            @endforeach
        </select>

        @error('adjustment_type')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Adjustment Type --}}

{{-- Transaction Type --}}
<div class="form-group row">
    <label for="transaction_type" class="col-md-4 col-form-label text-md-right">Transaction Type:</label>

    <div class="col-md-6">
        <select name="transaction_type" class="form-control" data-placeholder="Select a transaction type.">
            @foreach ($transactionTypes as $transactionType)
                <option value="{{ $transactionType }}" {{ (isset($inventoryAdjustment) && $inventoryAdjustment->transaction_type == $transactionType ? 'selected' : null) }}>{{ ucwords($transactionType) }}</option>
            @endforeach
        </select>

        @error('transaction_type')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Transaction Type --}}

{{-- Quantity --}}
<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>

    <div class="col-md-6">
        <input id="quantity" type="text" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $inventoryAdjustment->quantity ?? null) }}" placeholder="Quantity" required autofocus>

        @error('quantity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Quantity --}}

{{-- Reason --}}
<div class="form-group row">
    <label for="reason" class="col-md-4 col-form-label text-md-right">Reason:</label>

    <div class="col-md-6">
    <textarea id="reason" placeholder="Enter reason." class="form-control @error('reason') is-invalid @enderror" rows="3" name="reason">{{ old('reason', $inventoryAdjustment->reason ?? null) }}</textarea>
    @error('reason')
        <span class="invalid-feedback ml-4" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
    </div>
</div>
{{-- Reason --}}

<div class="form-group row">
    <label for="is_subtracted" class="col-md-4 text-md-right">Deducted:</label>

    <div class="col-md-6">
        <label class="checkbox">
            <input type="hidden" name="is_subtracted" value="0">
            <input type="checkbox" id="is_subtracted" name="is_subtracted" value="1"
            @if(old('is_subtracted', $inventoryAdjustment->is_subtracted ?? 1)) checked @endif >
            <span></span>
        </label>
        @error('is_subtracted')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#item_id').select2({
            placeholder: 'Select an item.',
            width: 'resolve',
            dropdownAutoWidth: true,
        });
    });
</script>