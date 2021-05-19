<div class="form-group row">
    <label for="customer_id" class="col-md-4 col-form-label text-md-right">Customer:</label>

    <div class="col-md-6">
        <select name="customer_id" class="form-control searchable-select" data-placeholder="Select a customer.">
            <option value=""></option>

            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" 
                    @if((isset($deduction) && $deduction->customer_id == $customer->id)
                    || (request()->customerId && request()->customerId == $customer->id))
                    selected="selected"
                    @endif>
                    {{ $customer->company }} ({{ $customer->personnel_name ?? $customer->extension_name }})
                </option>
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
    <label for="deduction_type" class="col-md-4 col-form-label text-md-right">Deduction Type:</label>

    <div class="col-md-6">
        <select name="deduction_type" class="form-control searchable-select" data-placeholder="Select deduction type.">
            <option value=""></option>

            @foreach ($deductionTypes as $deductionType)
                <option value="{{ $deductionType }}" {{ (isset($deduction) && $deduction->deduction_type == $deductionType ? 'selected' : null) }}>{{ ucwords($deductionType) }}</option>
            @endforeach
        </select>

        @error('deduction_type')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="amount" class="col-md-4 col-form-label text-md-right">Amount:</label>

    <div class="col-md-6">
        <input id="amount" type="text" class="form-control text-right @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $deduction->amount ?? null) }}" placeholder="Amount" required autofocus>

        @error('amount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>


<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <textarea id="description" placeholder="Enter description" class="form-control text-right @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $deduction->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
