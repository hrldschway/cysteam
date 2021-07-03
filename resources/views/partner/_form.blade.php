<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Vendor Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $vendor->name ?? null) }}"  placeholder="Vendor Name" required autofocus>

        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="tin" class="col-md-4 col-form-label text-md-right">TIN:</label>

    <div class="col-md-6">
        <input id="tin" type="text" class="form-control @error('tin') is-invalid @enderror" name="tin" value="{{ old('tin', $vendor->tin ?? null) }}" placeholder="TIN (OPTIONAL)" autofocus>

        @error('tin')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="address" class="col-md-4 col-form-label text-md-right">Address:</label>

    <div class="col-md-6">
        <input id="address" type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address', $vendor->address ?? null) }}" placeholder="Address (OPTIONAL)" autofocus>

        @error('address')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="contact_number" class="col-md-4 col-form-label text-md-right">Contact No:</label>

    <div class="col-md-6">
        <input id="contact_number" type="text" class="form-control @error('contact_number') is-invalid @enderror" name="contact_number" value="{{ old('contact_number', $vendor->contact_number ?? null) }}"  placeholder="Contact Number (OPTIONAL)" autofocus>

        @error('contact_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row return-to-inventory-wrapper">
    <label class="col-md-4 col-form-label text-md-right">ATC:</label>

    <div class="col-md-6 checkbox-inline">
        <label class="checkbox">
            <input type="hidden" name="is_atc" value="0">
            <input class="form-check-input" type="checkbox" name="is_atc" value="1" @if(old('is_atc', $vendor->is_atc ?? 0)) checked @endif>
            <span></span>
        </label>
        @error('is_atc')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

{{-- <div class="form-group row">
    <label for="withholding_tax" class="col-md-4 col-form-label text-md-right">Withholding Tax:</label>

    <div class="col-md-6">
        <input id="withholding_tax" type="text" class="form-control @error('withholding_tax') is-invalid @enderror" name="withholding_tax" value="{{ old('withholding_tax', $vendor->withholding_tax ?? null) }}" placeholder="Withholding Tax" autofocus>

        @error('withholding_tax')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div> --}}

<div class="form-group row">
    <label for="withholding_tax" class="col-md-4 col-form-label text-md-right">Withholding Tax:</label>

    <div class="col-md-6">
        <div class="input-group">
            <input id="withholding_tax" type="text" class="form-control text-right @error('withholding_tax') is-invalid @enderror" name="withholding_tax" value="{{ old('withholding_tax', $vendor->withholding_tax ?? null) }}" placeholder="Withholding Tax" autofocus>
            <div class="input-group-append">
                <span class="input-group-text">%</span>
            </div>
        </div>
        @error('withholding_tax')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="vat_type" class="col-md-4 col-form-label text-md-right">VAT Type:</label>

    <div class="col-md-6">
        <select name="vat_type" class="form-control clearable-searchable-select @error('document_type') is-invalid @enderror" data-placeholder="Select VAT Type.">
            <option value=""></option>
            @foreach ($vatTypes as $vatType)
                <option value="{{ $vatType }}" {{ (isset($vendor) && $vendor->vat_type == $vatType ? 'selected' : null) }}>{{ ucwords($vatType) }}</option>
            @endforeach
        </select>

        @error('vat_type')
            <span class="invalid-feedback d-block" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="contact_person" class="col-md-4 col-form-label text-md-right">Contact Person:</label>

    <div class="col-md-6">
        <input id="contact_person" type="text" class="form-control @error('name') is-invalid @enderror" name="contact_person" value="{{ old('contact_person', $vendor->contact_person ?? null) }}"  placeholder="Contact Person (OPTIONAL)" autofocus>

        @error('contact_person')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="contact_person_number" class="col-md-4 col-form-label text-md-right">Contact Person Number:</label>

    <div class="col-md-6">
        <input id="contact_person_number" type="text" class="form-control @error('name') is-invalid @enderror" name="contact_person_number" value="{{ old('contact_person_number', $vendor->contact_person_number ?? null) }}"  placeholder="Contact Person Number (OPTIONAL)" autofocus>

        @error('contact_person_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
