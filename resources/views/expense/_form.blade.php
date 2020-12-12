{{-- User --}}
<div class="form-group row">
    <label for="user" class="col-md-4 col-form-label text-md-right">User:</label>

    <div class="col-md-6">
        <select name="user_id" class="form-control" id="user_id">
            @foreach ($users as $user)
                <option value="{{ $user->id }}" {{ (isset($expense) && $expense->user_id == $user->id ? 'selected' : null) }}>{{ ucwords($user->name) }}</option>
            @endforeach
        </select>

        @error('user_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- User --}}

{{-- Expense Category --}}
<div class="form-group row">
    <label for="expense_category" class="col-md-4 col-form-label text-md-right">Expense Category:</label>

    <div class="col-md-6">
        <select name="expense_category" class="form-control jquery-select2-customer" id="expense_category">
            @foreach ($expenseCategories as $expenseCategory)
                <option value="{{ $expenseCategory }}" {{ (isset($expense) && $expense->expense_category == $expenseCategory ? 'selected' : null) }}>{{ ucwords($expenseCategory) }}</option>
            @endforeach
        </select>

        @error('expense_category')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Expense Category --}}

{{-- Particulars --}}
<div class="form-group row">
    <label for="particulars" class="col-md-4 col-form-label text-md-right">Particulars:</label>

    <div class="col-md-6">
        <input id="particulars" type="text" class="form-control @error('particulars') is-invalid @enderror" name="particulars" value="{{ old('particulars', $expense->particulars ?? null) }}" placeholder="Particulars" required autofocus>

        @error('particulars')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Particulars --}}

{{-- Reference --}}
<div class="form-group row">
    <label for="reference" class="col-md-4 col-form-label text-md-right">Reference:</label>

    <div class="col-md-6">
        <input id="reference" type="text" class="form-control @error('reference') is-invalid @enderror" name="reference" value="{{ old('reference', $expense->reference ?? null) }}" placeholder="Reference" required autofocus>

        @error('reference')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Reference --}}

{{-- Payee --}}
<div class="form-group row">
    <label for="payee" class="col-md-4 col-form-label text-md-right">Payee:</label>

    <div class="col-md-6">
        <input id="payee" type="text" class="form-control @error('payee') is-invalid @enderror" name="payee" value="{{ old('payee', $expense->payee ?? null) }}" placeholder="Payee" required autofocus>

        @error('payee')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Payee --}}

{{-- Amount --}}
<div class="form-group row">
    <label for="amount" class="col-md-4 col-form-label text-md-right">Amount:</label>

    <div class="col-md-6">
        <input id="amount" type="text" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $expense->amount ?? null) }}" placeholder="Amount" required autofocus>

        @error('amount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Amount --}}

{{-- Date Expense --}}
<div class="form-group row">
    <label for="date_expense" class="col-md-4 col-form-label text-md-right">Date Expense:</label>

    <div class="col-md-6">
        <input id="date_expense" type="date" class="form-control @error('date_expense') is-invalid @enderror" name="date_expense" value="{{ old('date_expense', $expense->date_expense ?? date('Y-m-d')) }}" placeholder="Date Expense" required autofocus>

        @error('date_expense')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Date Expense --}}
