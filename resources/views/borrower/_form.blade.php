<div class="form-group row">
    <label for="gender" class="col-md-4 col-form-label text-md-right">Customer:</label>
  
    <div class="col-md-6">
        <select name="customer_id" class="form-control searchable-select" id="customer_id" data-placeholder="Select customer" required>
            <option value=""></option>
            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" {{ (isset($borrower) && $borrower->customer_id == $customer->id ? 'selected' : null) }}>{{ ucwords($customer->name) }}</option>
            @endforeach
        </select>
  
        @error('customer_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="working_status" class="col-md-4 col-form-label text-md-right">Working Status:</label>

    <div class="col-md-6">
        <select name="working_status" class="form-control searchable-select" id="working_status" data-placeholder="Select a pay type.">
            @foreach ($workingStatuses as $workingStatus)
                <option value="{{ $workingStatus }}" {{ (isset($borrower) && $borrower->working_status == $workingStatus ? 'selected' : null) }}>{{ ucwords($workingStatus) }}</option>
            @endforeach
        </select>

        @error('working_status')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <textarea id="description" placeholder="Enter description." class="form-control @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $borrower->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>