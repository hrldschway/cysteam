<input type="hidden" name="adjustment_id" value="{{ $adjustment->id }}">

<div class="form-group row">
    <label for="document_type" class="col-md-4 col-form-label text-md-right">Document Type:</label>
    <div class="col-md-6">
        <select name="document_type" class="form-control clearable-searchable-select @error('document_type') is-invalid @enderror" data-placeholder="Select document type.">
            @foreach($documentTypes as $documentType)
                <option value="{{ $documentType }}">
                    {{ $documentType }}
                </option>
            @endforeach
        </select>

        @error('document_type')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="amount" class="col-md-4 col-form-label text-md-right">Amount:</label>

    <div class="col-md-6">
        <input id="amount" type="text" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $adjustment->amount ?? null) }}" placeholder="Amount" required autofocus>

        @error('amount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>