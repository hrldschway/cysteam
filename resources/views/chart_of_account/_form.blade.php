<div class="form-group row">
    <label for="account_type" class="col-md-4 col-form-label text-md-right">Account Type:</label>

    <div class="col-md-6">
        <input id="account_type" type="text" class="form-control @error('account_type') is-invalid @enderror" name="account_type" value="{{ old('account_type', $chartOfAccount->account_type ?? null) }}"  placeholder="Account Type" required autofocus>

        @error('account_type')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="type" class="col-md-4 col-form-label text-md-right">Account Type:</label>

    <div class="col-md-6">
        <input id="type" type="text" class="form-control @error('type') is-invalid @enderror" name="type" value="{{ old('type', $chartOfAccount->type ?? null) }}"  placeholder="Type" required autofocus>

        @error('type')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="financial_statement_classification" class="col-md-4 col-form-label text-md-right">FS Classification:</label>

    <div class="col-md-6">
        <input id="financial_statement_classification" type="text" class="form-control @error('financial_statement_classification') is-invalid @enderror" name="financial_statement_classification" value="{{ old('financial_statement_classification', $chartOfAccount->financial_statement_classification ?? null) }}"  placeholder="Financial Statement Classification" required autofocus>

        @error('financial_statement_classification')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="notes_classification" class="col-md-4 col-form-label text-md-right">Notes Classification:</label>

    <div class="col-md-6">
        <input id="notes_classification" type="text" class="form-control @error('notes_classification') is-invalid @enderror" name="notes_classification" value="{{ old('notes_classification', $chartOfAccount->notes_classification ?? null) }}"  placeholder="Notes Classification" required autofocus>

        @error('notes_classification')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="account_number" class="col-md-4 col-form-label text-md-right">Account Number:</label>

    <div class="col-md-6">
        <input id="account_number" type="text" class="form-control @error('account_number') is-invalid @enderror" name="account_number" value="{{ old('account_number', $chartOfAccount->account_number ?? null) }}"  placeholder="Account Number" required autofocus>

        @error('account_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="module" class="col-md-4 col-form-label text-md-right">Module:</label>

    <div class="col-md-6">
        <select name="module" class="form-control clearable-searchable-select @error('module') is-invalid @enderror" id="module" data-placeholder="Select a Module (OPTIONAL)">
            <option value=""></option>
            @foreach ($modules as $module)
                <option value="{{ $module }}" {{ (isset($chartOfAccount) && $chartOfAccount->module == $module ? 'selected' : null) }}>{{ ucwords($module) }}</option>
            @endforeach
        </select>

        @error('module')
            <span class="invalid-feedback" role="alert">
                <strong>The chart of account for purchase order already exists!</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $chartOfAccount->name ?? null) }}"  placeholder="Description" required autofocus>

        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
