<input type="hidden" name="adjustment_request_id" value="{{ $adjustmentRequest->id }}">
<input type="hidden" name="item_type" value="CartItem">

<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Document Type:</label>
    <span class="col-md-6 col-form-label">
        @if ($adjustmentRequest->document_type == 'Credit')
            Credit
        @elseif ($adjustmentRequest->document_type == 'Debit')
            Debit
        @endif
    </span>
</div>

@livewire('adjustment-request-item.form', ['adjustmentId' => $adjustment->id, 'adjustmentRequestId' => $adjustmentRequest->id], key($user->id))