{{-- Customer --}}
<div class="form-group row">
    <label for="customer_id" class="col-md-4 col-form-label text-md-right">Customer:</label>
    <div class="col-md-6">
        <select name="customer_id" class="form-control searchable-select @error('customer_id') is-invalid @enderror" data-placeholder="Select a customer.">
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}" 
                    @if((request('customerId') && request('customerId') == $customer->id))
                        selected="selected"
                    @endif>
                    {{ ucwords($customer->company) }} 
                    @if(env('DISTRIBUTOR_POS'))
                        {{ $customer->extension_name }}
                    @else
                        {{ $customer->personnel_name }}
                    @endif
                </option>
            @endforeach
        </select>

        @error('customer_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('customers.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Customer --}}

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
    <label class="col-md-4 col-form-label text-md-right">Due Date</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker @error('due_date_at') is-invalid @enderror" name="due_date_at" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('due_date_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group row">
    <label for="remarks" class="col-md-4 col-form-label text-md-right">Remarks:</label>

    <div class="col-md-6">
    <textarea id="remarks" placeholder="Enter Remarks" class="form-control @error('remarks') is-invalid @enderror" rows="3" name="remarks">{{ old('remarks', $debt->remarks ?? null) }}</textarea>
    @error('remarks')
        <span class="invalid-feedback ml-4" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
    </div>
</div>