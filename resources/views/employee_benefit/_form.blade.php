<div class="form-group row">
    <label for="employee_id" class="col-md-4 col-form-label text-md-right">Employee:</label>

    <div class="col-md-6 d-inline">
        <select name="employee_id" class="form-control searchable-select @error('employee_id') is-invalid @enderror" id="employee_id" data-placeholder="Select Employee">
            <option val=""></option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" 
                    @if((isset($employeeBenefit) && $employeeBenefit->employee_id == $employee->id)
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
    'employeeId' => isset($employeeBenefit) && $employeeBenefit->employee_id ? $employeeBenefit->employee_id : request()->employeeId]) }}" class="btn-sm btn-light">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>

<div class="form-group row">
    <label for="employee_benefit_type_id" class="col-md-4 col-form-label text-md-right">Employee Benefit Type:</label>

    <div class="col-md-6 d-inline">
        <select name="employee_benefit_type_id" class="form-control searchable-select @error('employee_benefit_type_id') is-invalid @enderror" id="employee_benefit_type_id" data-placeholder="Select Employee Benefit Type">
            <option val=""></option>
            @foreach ($employeeBenefitTypes as $employeeBenefitType)
                <option value="{{ $employeeBenefitType->id }}" 
                    @if((isset($employeeBenefit) && $employeeBenefit->employee_benefit_type_id == $employeeBenefitType->id)
                    || (request()->employeeBenefitTypeId && request()->employeeBenefitTypeId == $employeeBenefitType->id))
                    selected="selected"
                    @endif>
                    {{ ucwords($employeeBenefitType->name) }}
                </option>
            @endforeach
        </select>

        @error('employee_benefit_type_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('employeeBenefitTypes.create', [request()->from, 
    'employeeBenefitTypeId' => isset($employeeBenefit) && $employeeBenefit->employee_benefit_type_id ? $employeeBenefit->employee_benefit_type_id : request()->employeeBenefitTypeId]) }}" class="btn-sm btn-light">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>

<div class="form-group row">
    <label for="amount" class="col-md-4 col-form-label text-md-right">Amount:</label>

    <div class="col-md-6">
        <input id="amount" type="text" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $employeeBenefit->amount ?? null) }}" placeholder="Enter amount" required autofocus>

        @error('amount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>