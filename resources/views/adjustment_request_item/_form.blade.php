<input type="hidden" name="adjustment_request_id" value="{{ $adjustmentRequest->id }}">
<input type="hidden" name="item_type" value="CartItem">

@livewire('adjustment-request-item.form', ['adjustmentId' => $adjustment->id, 'adjustmentRequestId' => $adjustmentRequest->id], key($user->id))

<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <textarea id="description" placeholder="Enter description" class="form-control @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $adjustmentRequestItem->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

@push('scripts')
    <script>
        $(document).on('change paste keyup', '#price', function() {
            let price = $('#price').val();
            let quantity = $('#quantity').val();
            let amount = +(quantity * price).toFixed(2);

            $('#amount').val(amount);
        });
        
        $(document).on('change paste keyup', '#quantity', function() {
            let quantity = $('#quantity').val();
            let price = $('#price').val();
            let amount = +(quantity * price).toFixed(2);

            $('#amount').val(amount);
        });
    </script>
@endpush