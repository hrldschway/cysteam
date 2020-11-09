<div class="form-group row">
    <label for="transaction" class="col-md-4 col-form-label text-md-right">Transaction:</label>

    <div class="col-md-6">
        <select name="transaction" class="form-control" id="transaction">
            @foreach ($transactions as $transaction)
                <option value="{{ $transaction }}" {{ (isset($stockAdjustment) && $stockAdjustment->transaction == $mode ? 'selected' : null) }}>{{ ucwords($transaction) }}</option>
            @endforeach
        </select>

        @error('transaction')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    <a href="{{ route('municipalities.create') }}" class="btn btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>

<div class="form-group row">
    <label for="medicine_id" class="col-md-4 col-form-label text-md-right">Medicine:</label>

    <div class="col-md-6">
        <select name="medicine_id" class="form-control @error('medicine_id') is-invalid @enderror" id="medicine_id">
            @foreach ($medicines as $medicine)
                <option value="{{ $medicine->id }}" {{ (isset($stockAdjustment) && $stockAdjustment->medicine_id == $municipality->id ? 'selected' : null) }}>{{ ucwords($medicine->name) }}</option>
            @endforeach
        </select>

        @error('medicine_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    <a href="{{ route('municipalities.create') }}" class="btn btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>

<div class="form-group row">
    <label for="receipt_number" class="col-md-4 col-form-label text-md-right">Receipt Number:</label>

    <div class="col-md-6">
        <input id="receipt_number" type="text" class="form-control @error('receipt_number') is-invalid @enderror" name="receipt_number" value="{{ old('receipt_number', $stockAdjustment->receipt_number ?? null) }}" placeholder="Receipt Number (Optional)" required autofocus>
        @error('receipt_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="notes" class="col-md-4 col-form-label text-md-right">Notes:</label>

    <div class="col-md-6">
        <input id="notes" type="text" class="form-control @error('notes') is-invalid @enderror" name="notes" value="{{ old('notes', $stockAdjustment->notes ?? null) }}" placeholder="Notes" required autofocus>
        @error('notes')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>

    <div class="col-md-6">
        <input id="quantity" type="text" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $stockAdjustment->quantity ?? null) }}" placeholder="Quantity" required autofocus>
        @error('quantity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
