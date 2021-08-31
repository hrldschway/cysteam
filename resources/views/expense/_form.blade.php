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

{{-- Employee --}}
<div class="form-group row">
    <label for="employee_id" class="col-md-4 col-form-label text-md-right">Employee:</label>

    <div class="col-md-6">
        <select name="employee_id" class="form-control searchable-select" data-placeholder="Select an employee.">
            <option value=""></option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}"
                    @if((isset($expense) && $expense->employee_id == $employee->id)
                    || (request()->employeeId && request()->employeeId == $employee->id))
                    selected="selected"
                    @endif>
                    {{ $employee->first_name . ' ' . $employee->last_name }}
                </option>
            @endforeach
        </select>

        @error('employee_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>

    <a href="{{ route('employees.create', ['from' => url()->current(),
        'supplierId' => isset($expense) && $expense->supplier_id ? $expense->supplier_id : request()->supplierId]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Employee --}}

{{-- Supplier --}}
@route('expenses.create')
<div class="form-group row">
    <label for="supplier_id" class="col-md-4 col-form-label text-md-right">Supplier:</label>

    <div class="col-md-6">
        <select name="supplier_id" class="form-control searchable-select @error('supplier_id') is-invalid @enderror" data-placeholder="Select supplier.">
            <option value=""></option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}"
                    @if((isset($expense) && $expense->supplier_id == $supplier->id)
                    || (object_get($payable, 'partner_id', null) == $supplier->id))
                    selected="selected"
                    @endif>
                    {{ ucwords($supplier->name) }}
                </option>
            @endforeach
        </select>

        @error('supplier_id')
            <span class="invalid-feedback d-block" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('suppliers.create', ['from' => url()->current(),
        'employeeId' => isset($expense) && $expense->employee_id ? $expense->employee_id : request()->employeeId]) }}" class="btn-sm btn-light">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
@endroute
{{-- Supplier --}}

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

<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Expense Date:</label>

    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker @error('expense_at') is-invalid @enderror" name="expense_at" value="{{ old('expense_at', isset($expense) ? date('m/d/Y', strtotime($expense->expense_at)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>

            @error('expense_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group row">
    <label for="is_paid" class="col-md-4 text-md-right">Mark as Paid:</label>

    <div class="col-md-6">
        <label class="checkbox">
            <input type="hidden" name="is_paid" value="0">
            <input type="checkbox" id="is_paid" name="is_paid" value="1"
            @if(old('is_paid', $expense->is_paid ?? 0)) checked @endif >
            <span></span>
        </label>

        @error('is_paid')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
