{{-- Employee --}}
<div class="form-group row">
    <label for="employee_id" class="col-md-4 col-form-label text-md-right">Employee:</label>

    <div class="col-md-6">
        <select name="employee_id" class="form-control searchable-select" data-placeholder="Select an employee." required autofocus>
            <option value=""></option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}"
                    @if((isset($inventoryWithdrawal) && $inventoryWithdrawal->employee_id == $employee->id)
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
{{-- Employee --}}

<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-7">
        <textarea id="description" placeholder="Enter description" class="form-control @error('description') is-invalid @enderror" rows="3" name="description" required autofocus>{{ old('description', $inventoryWithdrawal->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>