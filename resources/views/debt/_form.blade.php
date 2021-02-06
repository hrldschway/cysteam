<div class="form-group row">
    <label for="customer_id" class="col-md-4 col-form-label text-md-right">Customer:</label>

    <div class="col-md-6">
        <select name="customer_id" class="form-control @error('customer_id') is-invalid @enderror" id="customer_id">
            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" {{ (isset($debt) && $debt->customer_id == $customer->id ? 'selected' : null) }}>{{ ucwords($customer->company) }} ({{ $customer->personnel_name }})</option>
            @endforeach
        </select>

        @error('customer_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
    <a href="{{ route('customers.create', [request()->session()->flash('from', request()->route()->getName())]) }}" class="ml-4 btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus float-right"></i>
    </a>
</div>

<div class="form-group row">
    <label for="amount_due" class="col-md-4 col-form-label text-md-right">Amount Due:</label>

    <div class="col-md-6">
        <input id="amount_due" type="text" class="form-control @error('amount_due') is-invalid @enderror" name="amount_due" value="{{ old('amount_due', $debt->amount_due ?? null) }}" placeholder="Amount Due" required autofocus>

        @error('amount_due')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="due_date" class="col-md-4 col-form-label text-md-right">Due Date:</label>

    <div class="col-md-6">
        <input id="due_date" type="date" class="form-control @error('due_date') is-invalid @enderror" name="due_date" value="{{ old('due_date', $debt->due_date ?? date('Y-m-d')) }}" placeholder="Due Date" required autofocus>

        @error('due_date')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="remarks" class="col-md-4 col-form-label text-md-right">Remarks:</label>

    <div class="col-md-6">
    <textarea id="remarks" placeholder="Enter Remarks" class="form-control @error('remarks') is-invalid @enderror" rows="3" name="remarks" required>{{ old('remarks', $debt->remarks ?? null) }}</textarea>
    @error('remarks')
        <span class="invalid-feedback ml-4" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#customer_id').select2({
                placeholder: 'Select a customer.',
                width: 'resolve',
                allowClear: true,
                dropdownAutoWidth: true,
            });
        });

        $('#customer_id').on("select2:select", function (e) {
            let customer = $('#customer_id').select2().val();
            fetch_data(customer);
        });

    </script>
@endpush