<div class="form-group">
    <label for="expense_id" class="col-sm-4 col-form-label text-md-right">Expense:</label>
    <label for="expense_id" class="col-sm-6 col-form-label pr-7">
        {{ $expense->particulars }}
    </label>
    <input type="hidden" name="expense_id" value="{{ $expense->id }}">
</div>

<div class="form-group row">
    <label for="chart_of_account_id" class="col-md-4 col-form-label text-md-right">Expense Category:</label>

    <div class="col-md-6">
        <select name="chart_of_account_id" class="form-control searchable-select">
            @foreach ($expenseCategories as $expenseCategory)
                <option value="{{ $expenseCategory->id }}" {{ (isset($expenseDistribution) && $expenseDistribution->chart_of_account_id == $expenseCategory->id ? 'selected' : null) }}>{{ ucwords($expenseCategory->name) }}</option>
            @endforeach
        </select>

        @error('chart_of_account_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="particulars" class="col-md-4 col-form-label text-md-right">Particulars:</label>

    <div class="col-md-6">
        <input id="particulars" type="text" class="form-control @error('particulars') is-invalid @enderror" name="particulars" value="{{ old('particulars', $expenseDistribution->particulars ?? null) }}" placeholder="Particulars" required autofocus>
        <small class="form-text text-muted d-block font-italic">Input the expense distributions particulars or description.</small>
        @error('particulars')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="amount" class="col-md-4 col-form-label text-md-right">Amount:</label>

    <div class="col-md-6">
        <input id="amount" type="text" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $expenseDistribution->amount ?? null) }}" placeholder="Amount" required autofocus>

        @error('amount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>