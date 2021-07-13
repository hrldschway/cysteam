<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $supplier->name ?? null) }}" placeholder="Name" required autofocus>

        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="email" class="col-md-4 col-form-label text-md-right">Email:</label>

    <div class="col-md-6">
        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $supplier->email ?? null) }}"  placeholder="Email (OPTIONAL)" autofocus>

        @error('email')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="address" class="col-md-4 col-form-label text-md-right">Address:</label>

    <div class="col-md-6">
        <input id="address" type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address', $supplier->address ?? null) }}"  placeholder="Address (OPTIONAL)" autofocus>

        @error('address')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="contacts" class="col-md-4 col-form-label text-md-right">Contact No:</label>

    <div class="col-md-6">
        <input id="contacts" type="tel" class="form-control @error('contacts') is-invalid @enderror" name="contacts" value="{{ old('contacts', $supplier->contacts ?? null) }}"  placeholder="Contact No." required autofocus>

        @error('contacts')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="tin" class="col-md-4 col-form-label text-md-right">TIN:</label>

    <div class="col-md-6">
        <input id="tin" type="text" class="form-control @error('tin') is-invalid @enderror" name="tin" value="{{ old('tin', $supplier->tin ?? null) }}" placeholder="TIN">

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
        <select name="mode_of_payment" class="form-control searchable-select @error('mode_of_payment') is-invalid @enderror" id="mode_of_payment">
            @foreach ($modes as $mode)
                <option value="{{ $mode }}" {{ (isset($supplier) && $supplier->mode_of_payment == $mode ? 'selected' : null) }}>{{ ucwords($mode) }}</option>
            @endforeach
        </select>

        @error('mode_of_payment')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="terms" class="col-md-4 col-form-label text-md-right">Payment Terms:</label>

    <div class="col-md-6">
        <select name="terms" class="form-control searchable-select @error('terms') is-invalid @enderror" id="terms">
            @foreach ($paymentTerms as $paymentTerm)
                <option value="{{ $paymentTerm }}" {{ (isset($supplier) && $supplier->terms == $paymentTerm ? 'selected' : null) }}>({{ str_replace('_', ' ', App\Enums\PaymentTerms::getKey($paymentTerm)) }}) - {{ $paymentTerm }}</option>
            @endforeach
        </select>

        @error('terms')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="vat_type" class="col-md-4 col-form-label text-md-right">Principal:</label>

    <div class="col-md-6 checkbox-inline">
        <label class="checkbox">
            <input type="hidden" name="is_principal" value="0">
            <input class="form-check-input" id="is_principal" type="checkbox" name="is_principal" value="1" @if(old('is_principal', $supplier->is_principal ?? 0)) checked @endif>
            <span></span>
        </label>
    </div>
</div>

<div class="form-group row">
    <label for="withholding_tax" class="col-md-4 col-form-label text-md-right">Withholding Tax:</label>

    <div class="col-md-6">
        <input id="withholding_tax" type="text" class="form-control @error('withholding_tax') is-invalid @enderror" name="withholding_tax" value="{{ old('withholding_tax', $supplier->withholding_tax ?? 0) }}" placeholder="Withholding Tax">

        @error('withholding_tax')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="vat_type" class="col-md-4 col-form-label text-md-right">Vat Type:</label>

    <div class="col-md-6">
        <select name="vat_type" class="form-control searchable-select @error('vat_type') is-invalid @enderror" id="vat_type">
            @foreach ($vatTypes as $vatType)
                <option value="{{ $vatType }}" {{ (isset($supplier) && $supplier->vat_type == $vatType ? 'selected' : null) }}>({{ str_replace('_', ' ', App\Enums\VatType::getKey($vatType)) }}) - {{ $vatType }}</option>
            @endforeach
        </select>

        @error('vat_type')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="vat_type" class="col-md-4 col-form-label text-md-right">Vatable:</label>

    <div class="col-md-6 checkbox-inline">
        <label class="checkbox">
            <input type="hidden" name="is_vatable" value="0">
            <input class="form-check-input" id="is_vatable" type="checkbox" name="is_vatable" value="1"
             @if(old('is_vatable', $supplier->is_vatable ?? 0)) checked @endif>
            <span></span>
        </label>
    </div>
</div>