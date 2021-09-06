@if (isset($pettyCash) && $pettyCash->pettyCashDisbursements->isNotEmpty())
    <div class="form-group row">
        <label for="amount" class="col-md-4 col-form-label text-md-right">Amount:</label>

        <div class="col-md-6">
            <input id="amount" type="text" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $pettyCash->amount ?? null) }}" placeholder="Amount" required autofocus>

            @error('amount')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <input type="hidden" name="employee_id" value="{{ $pettyCash->employee_id }}"/>
    <input type="hidden" name="purpose" value="{{ $pettyCash->purpose }}"/>
@else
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
        <label for="amount" class="col-md-4 col-form-label text-md-right">Amount:</label>

        <div class="col-md-6">
            <input id="amount" type="text" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $pettyCash->amount ?? null) }}" placeholder="Amount" required autofocus>

            @error('amount')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <div class="form-group row">
        <label for="purpose" class="col-md-4 col-form-label text-md-right">Purpose:</label>

        <div class="col-md-6">
            <input id="purpose" type="text" class="form-control @error('purpose') is-invalid @enderror" name="purpose" value="{{ old('purpose', $pettyCash->purpose ?? null) }}" placeholder="Purpose" required autofocus>
            <small class="form-text text-muted d-block font-italic">Input the purpose of petty cash.</small>
            @error('purpose')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
@endif
