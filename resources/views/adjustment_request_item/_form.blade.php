<input type="hidden" name="adjustment_request_id" value="{{ $adjustmentRequest->id }}">
<input type="hidden" name="item_type" value="CartItem">

@livewire('adjustment-request-item.form', ['adjustmentId' => $adjustment->id, 'adjustmentRequestId' => $adjustmentRequest->id], key($user->id))

<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <textarea id="description" placeholder="Enter description" class="form-control text-right @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $adjustmentRequestItem->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

@if ($adjustmentRequest->document_type == 'Credit')
    <div class="form-group row">
        <label for="adjustment_state" class="col-md-4 col-form-label text-md-right">Adjustment State:</label>
        <div class="col-md-6 radio-inline">
            @foreach ($adjustmentStates as $adjustmentState)
                <label class="radio">
                    <input type="radio" class="form-check-input" id="adjustment_state" name="adjustment_state" value="{{ $adjustmentState }}"/>
                    <span></span>
                    {{ $adjustmentState }}
                </label>
            @endforeach
        </div>
    </div>

    <div class="form-group row">
        <label for="isReturned" class="col-md-4 col-form-label text-md-right">Return to Inventory:</label>

        <div class="col-md-6">
            <label class="checkbox">
                <input type="hidden" name="is_returned" value="0">
                <input type="checkbox" id="is_returned" name="is_returned" value="1">
                <span></span>
            </label>
            @error('is_returned')
                <span class="invalid-feedback ml-4" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
@endif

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