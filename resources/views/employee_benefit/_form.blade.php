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
    <label for="employee_share_amount" class="col-md-4 col-form-label text-md-right">Employee Share amount:</label>

    <div class="col-md-6">
        <input id="employee_share_amount" type="text" class="form-control @error('employee_share_amount') is-invalid @enderror" name="employee_share_amount" value="{{ old('employee_share_amount', $employeeBenefit->employee_share_amount ?? null) }}" placeholder="Enter Employee Share Amount" required autofocus>

        @error('employee_share_amount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="employer_share_amount" class="col-md-4 col-form-label text-md-right">Employee Share amount:</label>

    <div class="col-md-6">
        <input id="employer_share_amount" type="text" class="form-control @error('employer_share_amount') is-invalid @enderror" name="employer_share_amount" value="{{ old('employer_share_amount', $employeeBenefit->employer_share_amount ?? null) }}" placeholder="Enter Employee Share Amount" required autofocus>

        @error('employer_share_amount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="is_based_on_salary" class="col-md-4 text-md-right">Based on salary:</label>

    <div class="col-md-6">
        <label class="checkbox">
            <input type="hidden" name="is_based_on_salary" value="0">
            <input type="checkbox" id="is_based_on_salary" name="is_based_on_salary" value="1"
            @if(old('is_based_on_salary', $employeeBenefit->is_based_on_salary ?? 0)) checked @endif >
            <span></span>
        </label>
        @error('is_based_on_salary')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>