@if (request()->truckingId && App\Models\Trucking::where('id', request()->truckingId)->exists())
    @php $trucking = App\Models\Trucking::find(request()->truckingId) @endphp
    <div class="form-group">
        <label for="trucking_id" class="col-sm-4 col-form-label text-md-right">Trucking:</label>
        <label for="trucking_id" class="col-sm-6 col-form-label pr-7">
            {{ $trucking->name }}
        </label>
        <input type="hidden" name="trucking_id" value="{{ $trucking->id }}">
    </div>
@endif
{{-- User --}}
<div class="form-group row">
    <label for="user" class="col-md-4 col-form-label text-md-right">Employee:</label>

    <div class="col-md-6">
        <select name="user_id" class="form-control searchable-select" data-placeholder="Select a user.">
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
        <select name="expense_category" class="form-control searchable-select" data-placeholder="Select an expense category.">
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
        <small class="form-text text-muted d-block font-italic">Input the expenses particulars or description.</small>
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
        <small class="form-text text-muted d-block font-italic">Input the expenses reference or Receipt Number.</small>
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
        <small class="form-text text-muted d-block font-italic">A person or establishment to whom money is paid or is to be paid, especially the person to whom a check is made payable</small>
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
    <label class="col-md-4 col-form-label text-md-right">Date Expense:</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker" name="date_expense" value="{{ old('date_expense', isset($expense) ? date('m/d/Y', strtotime($expense->date_expense)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('date_expense')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Date Expense --}}
