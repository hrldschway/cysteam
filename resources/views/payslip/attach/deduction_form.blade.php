<form method="POST" action="{{ route('payslips.attachEmployeeBenefitStore', [$payroll->id, $payslip->id]) }}" class="border-bottom">
    <div class="d-flex col-md-12">
        @csrf
        <div class="form-group row col-md-6">
            <label for="employee_benefit_id" class="col-md-4 col-form-label">Employee Benefit:</label>
            <div class="col-md-8">
                <select name="employee_benefit_id" class="form-control clearable-searchable-select @error('employee_benefit_id') is-invalid @enderror" id="employee_benefit_id" data-placeholder="Select Employee Benefit">
                    <option value=""></option>
                    @foreach ($employeeBenefitOptions as $employeeBenefitOption)
                        <option value="{{ $employeeBenefitOption->id }}"
                            @if (isset($payslip) && $payslip->employeeBenefits->isNotEmpty() && $payslip->employeeBenefits()->first()->id == $employeeBenefitOption->id)
                                selected
                            @endif>
                            {{ $employeeBenefitOption->employeeBenefitType->name }} 
                        </option>
                    @endforeach
                </select>
    
                @error('employee_benefit_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
        <div class="form-group">
            <div>
                <button type="submit" class="btn btn-primary">
                    Add
                </button>
            </div>
        </div>
    </div>
</form>