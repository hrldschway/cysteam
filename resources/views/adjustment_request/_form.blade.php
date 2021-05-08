<input type="hidden" name="adjustment_id" value="{{ $adjustment->id }}">

<div class="form-group">
    <label for="document_type" class="col-form-label text-md-right">Document Type:</label>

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