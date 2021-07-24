<div class="form-group row">
    <label for="trucking_id" class="col-md-4 col-form-label text-md-right">Trucking:</label>
    <label for="trucking_id" class="col-md-6 col-form-label pr-7">{{ $trucking->name }}</label>
    <input type="hidden" name="trucking_id" value="{{ $trucking->id }}">
</div>

<div class="form-group row">
    <label for="employee_id" class="col-md-4 col-form-label text-md-right">Agent:</label>
    <div class="col-md-6">
        <select name="employee_id" class="form-control searchable-select @error('employee_id') is-invalid @enderror" data-placeholder="Select an agent" required>
            <option value=""></option>
            @foreach($employees as $employee)
                <option value="{{ $employee->id }}" 
                    @if((request('employeeId') && request('employeeId') == $employee->id))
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
    <label for="job_description" class="col-md-4 col-form-label text-md-right">Job Description:</label>
    <div class="col-md-6">
        <select name="job_description" class="form-control searchable-select @error('job_description') is-invalid @enderror" data-placeholder="Select a job description" required>
            <option value=""></option>
            @foreach($jobDescriptions as $jobDescription)
                <option value="{{ $jobDescription }}">
                    {{ $jobDescription }}
                </option>
            @endforeach
        </select>

        @error('job_description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>