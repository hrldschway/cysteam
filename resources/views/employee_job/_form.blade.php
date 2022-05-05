<div class="form-group">
    <label for="employee_id" class="col-sm-4 col-form-label text-md-right">Employee:</label>
    <label for="employee_id" class="col-sm-6 col-form-label pr-7">
        {{ ucwords($employee->first_name) }} {{ ucwords($employee->last_name) }}
    </label>
    <input type="hidden" name="employee_id" value="{{ $employee->id }}">
</div>

<div class="form-group row">
    <label for="id_number" class="col-md-4 col-form-label text-md-right">ID Number:</label>

    <div class="col-md-6">
        <input id="id_number" type="text" class="form-control @error('id_number') is-invalid @enderror" name="id_number"
            value="{{ old('id_number', $employeeJob->id_number ?? null) }}" placeholder=" Enter Id Number" required
            autofocus>

        @error('id_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Date of Joining:</label>

    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker @error('date_of_joining') is-invalid @enderror"
                name="date_of_joining"
                value="{{ old('date_of_joining', isset($employeeJob) ? date('m/d/Y', strtotime($employeeJob->date_of_joining)) : date('m/d/Y')) }}"
                readonly placeholder="Select date" />
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>

            @error('date_of_joining')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group row">
    <label for="department_id" class="col-md-4 col-form-label text-md-right">Department:</label>

    <div class="col-md-6 d-inline">
        <select name="department_id" id="department_id"
            class="form-control @error('department_id') is-invalid @enderror">
        </select>

        @error('department_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('departments.index') }}" class="btn-sm btn-light" target="_blank">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>

<div class="form-group row">
    <label for="employee_status" class="col-md-4 col-form-label text-md-right">Employee Status:</label>

    <div class="col-md-6">
        <select name="employee_status" class="form-control searchable-select" id="employee_status"
            data-placeholder="Select a employee status.">
            @foreach ($employeeStatus as $employeeState)
                <option value="{{ $employeeState }}"
                    {{ isset($employeeJob) && $employeeJob->employee_status == $employeeState ? 'selected' : null }}>
                    {{ ucwords($employeeState) }}</option>
            @endforeach
        </select>

        @error('employee_status')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="employee_rate_id" class="col-md-4 col-form-label text-md-right">Employee Rate:</label>

    <div class="col-md-6 d-inline">
        <select name="employee_rate_id" id="employee_rate_id"
            class="form-control @error('employee_rate_id') is-invalid @enderror">
        </select>

        @error('employee_rate_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('employeeRates.index') }}" class="btn-sm btn-light" target="_blank">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>

<div class="form-group row">
    <label for="designation" class="col-md-4 col-form-label text-md-right">Designation:</label>

    <div class="col-md-6">
        <input id="designation" type="text" class="form-control @error('designation') is-invalid @enderror"
            name="designation" value="{{ old('designation', $employeeJob->designation ?? null) }}"
            placeholder="Enter Designation" required>

        @error('designation')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function(e) {
            renderDepartmentSelect();
            renderEmployeeRateSelect();
        });

        function renderDepartmentSelect() {
            $('#department_id').select2({
                placeholder: 'Select a department',
                width: '100%',
                ajax: {
                    url: "{{ route('employeeJobs.departments') }}",
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page || 1,
                        }
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages
                            }
                        };
                    }
                }
            });

            if ("{{ $employeeJob }}") {
                let selected = $("<option selected='selected'></option>")
                    .val("{{ object_get($employeeJob->department, 'id', null) }}")
                    .text("{{ object_get($employeeJob->department, 'name', null) }}");
                $("#department_id").append(selected).trigger('change');
            }
        }

        function renderEmployeeRateSelect() {
            $('#employee_rate_id').select2({
                placeholder: 'Select an employee rate',
                width: '100%',
                ajax: {
                    url: "{{ route('employeeJobs.employeeRates') }}",
                    data: function(params) {
                        return {
                            search: params.term,
                            page: params.page || 1
                        };
                    }
                },
                processResults: function(data) {
                    return {
                        results: data.results,
                        pagination: {
                            more: data.hasMorePages,
                        }
                    };
                }
            });

            if ("{{ $employeeJob }}") {
                let selected = $("<option selected='selected'></option>")
                    .val("{{ object_get($employeeJob->employeeRate, 'id', null) }}")
                    .text("{{ object_get($employeeJob->employeeRate, 'name', null) }}");
                $("#employee_rate_id").append(selected).trigger('change');
            }
        }
    </script>
@endpush
