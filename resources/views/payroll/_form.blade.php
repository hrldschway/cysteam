<div class="form-group row">
    <label for="employee_id" class="col-md-4 col-form-label text-md-right">Employee:</label>

    <div class="col-md-6 d-inline">
        <select name="employee_id" class="form-control searchable-select @error('employee_id') is-invalid @enderror" id="employee_id" data-placeholder="Select Employee">
            <option val=""></option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" 
                    @if((isset($payroll) && $payroll->employee_id == $employee->id)
                    || (request()->employeeId && request()->employeeId == $employee->id))
                    selected="selected"
                    @endif>
                    {{ ucwords($employee->first_name) }} {{ ucwords($employee->last_name)}}
                </option>
            @endforeach
        </select>

        @error('employee_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('employees.create', [request()->from, 
    'employeeId' => isset($payroll) && $payroll->employee_id ? $payroll->employee_id : request()->employeeId]) }}" class="btn-sm btn-light">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>