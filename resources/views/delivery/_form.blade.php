{{-- Customer --}}
<div class="form-group row">
    <label for="customer_id" class="col-md-4 col-form-label text-md-right">Customer:</label>
    <div class="col-md-6">
        <select name="customer_id" class="form-control searchable-select @error('customer_id') is-invalid @enderror" data-placeholder="Select a customer.">
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}" 
                    @if((isset($delivery) && $delivery->customer_id == $customer->id)
                        || (request('customerId') && request('customerId') == $customer->id))
                        selected="selected"
                    @endif>
                    {{ ucwords($customer->company) }} ({{ $customer->personnel_name }})
                </option>
            @endforeach
        </select>

        @error('customer_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('customers.create', ['from' => url()->current(), 
        'userId' => (isset($delivery) && $delivery->delivered_by) ? $delivery->delivered_by : request()->userId]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Customer --}}

{{-- Delivered By --}}
<div class="form-group row">
    <label for="delivered_by" class="col-md-4 col-form-label text-md-right">Delivered By:</label>
    <div class="col-md-6">
        <select name="delivered_by" class="form-control searchable-select @error('delivered_by') is-invalid @enderror" data-placeholder="Select a deliverer.">
            @foreach($users as $user)
                <option value="{{ $user->id }}" 
                    @if((isset($delivery) && $delivery->delivered_by == $user->id)
                        || (request('userId') && request('userId') == $user->id))
                        selected="selected"
                    @endif>
                    {{ ucwords($user->name) }}
                </option>
            @endforeach
        </select>

        @error('delivered_by')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('customers.create', ['from' => url()->current(),
        'customerId' => (isset($delivery) && $delivery->customer) ? $delivery->customer_id : request()->customerId]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Delivered By --}}

{{-- Delivery Date --}}
<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Delivery Date</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker" name="delivery_date_at" value="{{ old('delivery_date_at', isset($delivery) && $delivery->delivery_date_at ? date('m/d/Y', strtotime($delivery->delivery_date_at)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('delivery_date_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Delivery Date --}}

{{-- Amount --}}
<div class="form-group row">
    <label for="amount" class="col-md-4 col-form-label text-md-right">Amount:</label>

    <div class="col-md-6">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    ₱
                </span>
            </div>
            <input id="amount" type="text" class="form-control text-right @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $delivery->amount ?? null) }}" placeholder="Amount">

            @error('amount')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Amount --}}

{{-- Contact No. --}}
<div class="form-group row">
    <label for="contact_number" class="col-md-4 col-form-label text-md-right">Contact No.:</label>

    <div class="col-md-6">
        <input id="contact_number" type="text" class="form-control @error('contact_number') is-invalid @enderror" name="contact_number" value="{{ old('contact_number', $delivery->contact_number ?? null) }}" placeholder="Contact No.">

        @error('contact_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Contact No. --}}

{{-- Address --}}
<div class="form-group row">
    <label for="address" class="col-md-4 col-form-label text-md-right">Address:</label>

    <div class="col-md-6">
        <textarea id="address" placeholder="Address" class="form-control @error('address') is-invalid @enderror" rows="3" name="address">{{ old('address', $delivery->address ?? null) }}</textarea>

        @error('address')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Address --}}

{{-- Remarks --}}
<div class="form-group row">
    <label for="remarks" class="col-md-4 col-form-label text-md-right">Remarks:</label>

    <div class="col-md-6">
        <textarea id="remarks" placeholder="Remarks" class="form-control @error('remarks') is-invalid @enderror" rows="3" name="remarks">{{ old('remarks', $delivery->remarks ?? null) }}</textarea>

        @error('remarks')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Remarks --}}

{{-- Is Delivered --}}
<div class="form-group row">
    <div class="col-md-6 offset-md-4">
        <div class="form-check">
            <input type="hidden" name="is_delivered" value="0">
            <input class="form-check-input" id="is_delivered" type="checkbox" name="is_delivered" value="1" @if(old('is_delivered', $item->is_delivered ?? 0)) checked @endif>
            <label class="form-check-label" for="is_delivered">
                Delivered
            </label>
        </div>
    </div>
</div>
{{-- Is Delivered --}}