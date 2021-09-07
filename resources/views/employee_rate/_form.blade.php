<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $employeeRate->name ?? null) }}" placeholder="Name" required autofocus>

        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="employee_type" class="col-md-4 col-form-label text-md-right">Employee Type:</label>

    <div class="col-md-6">
        <select name="employee_type" class="form-control searchable-select" id="employee_type" data-placeholder="Select a employee type.">
            @foreach ($employeeTypes as $employeeType)
                <option value="{{ $employeeType }}" {{ (isset($employeeRate) && $employeeRate->employee_type == $employeeType ? 'selected' : null) }}>{{ ucwords($employeeType) }}</option>
            @endforeach
        </select>

        @error('employee_type')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="salary_rate" class="col-md-4 col-form-label text-md-right">Salary rate:</label>

    <div class="col-md-6">
        <input id="salary_rate" type="text" class="form-control @error('salary_rate') is-invalid @enderror" name="salary_rate" value="{{ old('salary_rate', $employeeRate->salary_rate ?? null) }}" placeholder="Salary Rate" required autofocus>

        @error('salary_rate')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="pay_type" class="col-md-4 col-form-label text-md-right">Pay Type:</label>

    <div class="col-md-6">
        <select name="pay_type" class="form-control searchable-select" id="pay_type" data-placeholder="Select a pay type.">
            @foreach ($payTypes as $payType)
                <option value="{{ $payType }}" {{ (isset($employeeRate) && $employeeRate->pay_type == $payType ? 'selected' : null) }}>{{ ucwords($payType) }}</option>
            @endforeach
        </select>

        @error('pay_type')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>