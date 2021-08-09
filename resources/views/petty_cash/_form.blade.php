<div class="form-group row">
    <label for="employee_id" class="col-md-4 col-form-label text-md-right">Employee:</label>

    <div class="col-md-6">
        <select name="employee_id" class="form-control searchable-select" data-placeholder="Select an employee." required autofocus>
            <option value=""></option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}"
                    @if((isset($pettyCash) && $pettyCash->employee_id == $employee->id)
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

    <a href="{{ route('employees.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>

<div class="form-group row">
    <label for="budget_amount" class="col-md-4 col-form-label text-md-right">Budget Amount:</label>

    <div class="col-md-6">
        <input id="budget_amount" type="text" class="form-control @error('budget_amount') is-invalid @enderror" name="budget_amount" value="{{ old('budget_amount', $pettyCash->budget_amount ?? null) }}" placeholder="Amount" required autofocus>

        @error('budget_amount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <input id="description" type="text" class="form-control @error('description') is-invalid @enderror" name="description" value="{{ old('description', $pettyCash->description ?? null) }}" placeholder="Description" required autofocus>
        <small class="form-text text-muted d-block font-italic">Input the petty cash description.</small>
        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
