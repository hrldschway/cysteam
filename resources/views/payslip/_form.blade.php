<input type="hidden" name="payroll_id" value="{{ $payroll->id }}">

<div class="form-group row">
    <label for="employee_id" class="col-md-4 col-form-label text-md-right">Employee:</label>

    <div class="col-md-6 d-inline">
        <select name="employee_id" class="form-control searchable-select @error('employee_id') is-invalid @enderror" id="employee_id" data-placeholder="Select Employee">
            <option val=""></option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" 
                    @if((isset($payslip) && $payslip->employee_id == $employee->id)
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
    'employeeId' => isset($payslip) && $payslip->employee_id ? $payslip->employee_id : request()->employeeId]) }}" class="btn-sm btn-light">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>

<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Start Date:</label>

    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker @error('start_at') is-invalid @enderror" name="start_at" value="{{ old('start_at', isset($payslip) ? date('m/d/Y', strtotime($payslip->start_at)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('start_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">End Date:</label>

    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker @error('end_at') is-invalid @enderror" name="end_at" value="{{ old('end_at', isset($payslip) ? date('m/d/Y', strtotime($payslip->end_at)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('end_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group row">
    <label for="remarks" class="col-md-4 col-form-label text-md-right">Remarks:</label>

    <div class="col-md-6">
        <textarea id="remarks" placeholder="Enter remarks." class="form-control @error('remarks') is-invalid @enderror" rows="3" name="remarks">{{ old('remarks', $payroll->remarks ?? null) }}</textarea>

        @error('remarks')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>