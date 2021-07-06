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

{{-- Type of Expense --}}
<div class="form-group row">
    <label for="type_of_expense" class="col-md-4 col-form-label text-md-right">Type of Expense:</label>

    <div class="col-md-6">
        <select name="type_of_expense" class="form-control searchable-select" data-placeholder="Select the type of expense.">
            @foreach ($expenseTypes as $expenseType)
                <option value="{{ $expenseType }}" {{ (isset($expense) && $expense->type_of_expense == $expenseType ? 'selected' : null) }}>{{ ucwords($expenseType) }}</option>
            @endforeach
        </select>

        @error('type_of_expense')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Type of Expense --}}

{{-- Expense Category --}}
<div class="form-group row">
    <label for="chart_of_account_id" class="col-md-4 col-form-label text-md-right">Expense Category:</label>

    <div class="col-md-6">
        <select name="chart_of_account_id" class="form-control searchable-select" data-placeholder="Select an expense category.">
            @foreach ($expenseCategories as $expenseCategory)
                <option value="{{ $expenseCategory }}" {{ (isset($expense) && $expense->chart_of_account_id == $expenseCategory->id ? 'selected' : null) }}>{{ ucwords($expenseCategory->name) }}</option>
            @endforeach
        </select>

        @error('chart_of_account_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Expense Category --}}

{{-- Vendor --}}
<div class="form-group row">
    <label for="vendor_id" class="col-md-4 col-form-label text-md-right">Vendor:</label>

    <div class="col-md-6">
        <select name="vendor_id" class="form-control clearable-searchable-select @error('vendor_id') is-invalid @enderror" data-placeholder="Select vendor.">
            <option value=""></option>
            @foreach ($vendors as $vendor)
                <option value="{{ $vendor->id }}" 
                    @if((isset($expense) && $expense->vendor_id == $vendor->id)
                    || (request()->vendorId && request()->vendorId == $vendor->id))
                    selected="selected"
                    @endif>
                    {{ ucwords($vendor->name) }}
                </option>
            @endforeach
        </select>

        @error('vendor_id')
            <span class="invalid-feedback d-block" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('vendors.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Vendor --}}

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

{{-- Taxable --}}
<div class="form-group row return-to-inventory-wrapper">
    <label class="col-md-4 col-form-label text-md-right">Taxable:</label>

    <div class="col-md-6 checkbox-inline">
        <label class="checkbox">
            <input type="hidden" name="is_taxable" value="0">
            <input type="checkbox" name="is_taxable" value="1" 
                @if (isset($expense) && $expense->tax_amount > 0)
                    checked
                @endif>
            <span></span>
        </label>
        @error('is_taxable')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Taxable --}}

{{-- Withholding Tax --}}
<div class="form-group row">
    <label for="withholding_tax" class="col-md-4 col-form-label text-md-right">Withholding Tax:</label>

    <div class="col-md-6">
        <input id="withholding_tax" type="text" class="form-control @error('withholding_tax') is-invalid @enderror" name="withholding_tax" value="{{ old('withholding_tax', $expense->withholding_tax ?? null) }}" placeholder="Withholding Tax" autofocus>

        @error('withholding_tax')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Withholding Tax --}}

{{-- Tin Number --}}
<div class="form-group row">
    <label for="tin_number" class="col-md-4 col-form-label text-md-right">TIN:</label>

    <div class="col-md-6">
        <input id="tin_number" type="text" class="form-control @error('tin_number') is-invalid @enderror" name="tin_number" value="{{ old('tin_number', $expense->tin_number ?? null) }}" placeholder="TIN" autofocus>

        @error('tin_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
{{-- Tin Number --}}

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

{{-- Is Recurring --}}
<div class="form-group row return-to-inventory-wrapper">
    <label class="col-md-4 col-form-label text-md-right">Is Recurring:</label>

    <div class="col-md-6 checkbox-inline">
        <label class="checkbox">
            <input type="hidden" name="is_recurring" value="0">
            <input class="form-check-input" type="checkbox" name="is_recurring" value="1" @if(old('is_recurring', $expense->is_recurring ?? 0)) checked @endif>
            <span></span>
        </label>
        @error('is_recurring')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Is Recurring --}}

{{-- Recurring Date --}}
<div class="form-group row">
    <label for="recurring_date" class="col-md-4 col-form-label text-md-right">Recurring Date:</label>

    <div class="col-md-6">
        <select name="recurring_date" class="form-control clearable-searchable-select @error('recurring_date') is-invalid @enderror" data-placeholder="Select an recurring date.">
            <option value=""></option>
            @foreach ($recurringOptions as $recurringOption)
                <option value="{{ $recurringOption }}" {{ (isset($expense) && $expense->recurring_date == $recurringOption ? 'selected' : null) }}>{{ ucwords($recurringOption) }}</option>
            @endforeach
        </select>

        @error('recurring_date')
            <span class="invalid-feedback d-block" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Recurring Date --}}

{{-- Recurring End Date --}}
<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Recurring End Date:</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker" name="recurring_end_at" value="{{ old('recurring_end_at', isset($expense) && $expense->recurring_end_at ? date('m/d/Y', strtotime($expense->recurring_end_at)) : '') }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('recurring_end_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Recurring End Date --}}