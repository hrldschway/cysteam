<div class="form-group row">
    <label for="personnel_name" class="col-md-4 col-form-label text-md-right">Personnel Name:</label>

    <div class="col-md-6">
        <input id="personnel_name" type="text" class="form-control @error('personnel_name') is-invalid @enderror" name="personnel_name" value="{{ old('personnel_name', $customer->personnel_name ?? null) }}"  placeholder="Personnel Name" required autofocus>

        @error('personnel_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="company" class="col-md-4 col-form-label text-md-right">Company:</label>

    <div class="col-md-6">
        <input id="company" type="text" class="form-control @error('company') is-invalid @enderror" name="company" value="{{ old('company', $customer->company ?? null) }}" placeholder="Company (OPTIONAL)" autofocus>

        @error('company')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

{{-- Customer Category --}}
<div class="form-group row">
    <label for="customer_category_id" class="col-md-4 col-form-label text-md-right">Customer Category:</label>

    <div class="col-md-6 d-inline">
        <select name="customer_category_id" class="form-control searchable-select @error('customer_category_id') is-invalid @enderror" id="customer_category_id">
            <option val=""></option>
            @foreach ($customerCategories as $customerCategory)
                <option value="{{ $customerCategory->id }}" 
                    @if((isset($customer) && $customer->customer_category_id == $customerCategory->id)
                    || (request()->customerCategoryId && request()->customerCategoryId == $customerCategory->id))
                    selected="selected"
                    @endif>
                    {{ ucwords($customerCategory->category) }}
                </option>
            @endforeach
        </select>

        @error('customer_category_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('customerCategories.create', ['from' => url()->current(), 
    'customerCategoryId' => isset($customer) && $customer->customer_category_id ? $customer->customer_category_id : request()->customerCategoryId]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Customer Category --}}


<div class="form-group row">
    <label for="details" class="col-md-4 col-form-label text-md-right">Company Details:</label>

    <div class="col-md-6">
        <input id="details" type="text" class="form-control @error('details') is-invalid @enderror" name="details" value="{{ old('details', $customer->details ?? null) }}"  placeholder="Company Details (OPTIONAL)" autofocus>

        @error('details')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

{{-- Municipality --}}
<div class="form-group row">
    <label for="municipality_id" class="col-md-4 col-form-label text-md-right">Municipality:</label>

    <div class="col-md-6 d-inline">
        <select name="municipality_id" class="form-control searchable-select @error('municipality_id') is-invalid @enderror" id="municipality_id">
            <option val=""></option>
            @foreach ($municipalities as $municipality)
                <option value="{{ $municipality->id }}" 
                    @if((isset($customer) && $customer->municipality_id == $municipality->id)
                    || (request()->municipalityId && request()->municipalityId == $municipality->id))
                    selected="selected"
                    @endif>
                    {{ ucwords($municipality->name) }}
                </option>
            @endforeach
        </select>

        @error('municipality_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('municipalities.create', [request()->from, 
    'municipalityId' => isset($customer) && $customer->municipality_id ? $customer->municipality_id : request()->municipalityId]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Municipality --}}

<div class="form-group row">
    <label for="street" class="col-md-4 col-form-label text-md-right">Street:</label>

    <div class="col-md-6">
        <input id="street" type="text" class="form-control @error('street') is-invalid @enderror" name="street" value="{{ old('street', $customer->street ?? null) }}"  placeholder="Street" autofocus>

        @error('street')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

{{-- @if ($customer != null)
    @livewire('customer.address.form', ['customerId' => $customer->id], key($user->id))
@else
    @livewire('customer.address.form', key($user->id))
@endif --}}

<div class="form-group row">
    <label for="contact_number" class="col-md-4 col-form-label text-md-right">Contact No:</label>

    <div class="col-md-6">
        <input id="contact_number" type="text" class="form-control @error('contact_number') is-invalid @enderror" name="contact_number" value="{{ old('contact_number', $customer->contact_number ?? null) }}"  placeholder="Contact Number (OPTIONAL)" autofocus>

        @error('contact_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="email" class="col-md-4 col-form-label text-md-right">Email:</label>

    <div class="col-md-6">
        <input id="email" type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $customer->email ?? null) }}"  placeholder="Email (OPTIONAL)" autofocus>

        @error('email')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="tin" class="col-md-4 col-form-label text-md-right">TIN:</label>

    <div class="col-md-6">
        <input id="tin" type="text" class="form-control @error('address') is-invalid @enderror" name="tin" value="{{ old('tin', $customer->tin ?? null) }}"  placeholder="TIN (OPTIONAL)" autofocus>

        @error('tin')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="mode_of_payment" class="col-md-4 col-form-label text-md-right">Mode of payment:</label>

    <div class="col-md-6">
        <select name="mode_of_payment" class="form-control searchable-select" id="mode_of_payment" data-placeholder="Select a mode of payment.">
            @foreach ($modes as $mode)
                <option value="{{ $mode }}" {{ (isset($customer) && $customer->mode_of_payment == $mode ? 'selected' : null) }}>{{ ucwords($mode) }}</option>
            @endforeach
        </select>

        @error('mode_of_payment')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>


{{-- Credit Limit --}}
<div class="form-group row">
    <label for="credit_limit" class="col-md-4 col-form-label text-md-right">Credit Limit:</label>

    <div class="col-md-6">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    ₱
                </span>
            </div>
            <input id="credit_limit" type="text" class="form-control text-right @error('credit_limit') is-invalid @enderror" name="credit_limit" value="{{ old('credit_limit', $customer->credit_limit ?? null) }}" placeholder="Credit Limit">

            @error('credit_limit')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Credit Limit --}}

{{-- Subinventory --}}
<div class="form-group row">
    <label for="sub_inventory_id" class="col-md-4 col-form-label text-md-right">Subinventory:</label>

    <div class="col-md-6 d-inline">
        <select name="sub_inventory_id" class="form-control searchable-select" id="sub_inventory_id" data-placeholder="Select a subinventory.">
            <option value="" name="sub_inventory_id">No Selected Subinventory</option>
            @forelse ($subInventories as $subInventory)
                <option value="{{ $subInventory->id }}" {{ isset($customer) && $customer->sub_inventory_id == $subInventory->id ? 'selected' : null }}>
                    {{ ucwords($subInventory->name) }}
                </option>
             @endforeach
        </select>

        @error('sub_inventory_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('subInventories.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Subinventory --}}