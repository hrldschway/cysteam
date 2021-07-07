<div class="form-group row">
    <label for="parent_id" class="col-md-4 col-form-label text-md-right">Chart Of Account:</label>

    <a href="{{ route('chartOfAccounts.show', $chartOfAccount->id) }}" class="col-md-4 col-form-label">
        {{ $chartOfAccount->name }}
    </a>
</div>
<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $accountTitle->name ?? null) }}"  placeholder="Name" required autofocus>

        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="code" class="col-md-4 col-form-label text-md-right">Code:</label>

    <div class="col-md-6">
        <input id="code" type="text" class="form-control @error('code') is-invalid @enderror" name="code" value="{{ old('code', $accountTitle->code ?? null) }}" placeholder="Code" required autofocus>

        @error('code')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row return-to-inventory-wrapper">
    <label class="col-md-4 col-form-label text-md-right">Is Payable:</label>

    <div class="col-md-6 checkbox-inline">
        <label class="checkbox">
            <input type="hidden" name="is_atc" value="0">
            <input class="form-check-input" type="checkbox" name="is_payable" value="1" @if(old('is_payable', $chartOfAccount->is_payable ?? 0)) checked @endif>
            <span></span>
        </label>
        @error('is_payable')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>