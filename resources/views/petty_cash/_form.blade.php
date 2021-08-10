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
    <label for="budget_amount" class="col-md-4 col-form-label text-md-right">Budget Amount:</label>

    <div class="col-md-6">
        <input id="budget_amount" type="text" class="form-control @error('budget_amount') is-invalid @enderror" name="budget_amount" value="{{ old('budget_amount', $pettyCash->budget_amount ?? null) }}" placeholder="Amount" required autofocus>

        @error('budget_amount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <input id="description" type="text" class="form-control @error('description') is-invalid @enderror" name="description" value="{{ old('description', $pettyCash->description ?? null) }}" placeholder="Description" required autofocus>
        <small class="form-text text-muted d-block font-italic">Input the petty cash description.</small>
        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="mode_of_payment" class="col-md-4 col-form-label text-md-right">Mode of Payment:</label>

    <div class="col-md-6">
        <select name="mode_of_payment" id="mode_of_payment" class="form-control clearable-searchable-select" data-placeholder="Select mode of payment." required autofocus>
            <option value=""></option>
            @foreach ($modeOfPayments as $modeOfPayment)
            <option value="{{ $modeOfPayment }}" {{ (isset($pettyCash) && $pettyCash->mode_of_payment == $modeOfPayment ? 'selected' : null) }}>
                {{ ucwords($modeOfPayment) }}
            </option>
            @endforeach
        </select>

        @error('mode_of_payment')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row bank-wrapper" style="display: none">
    <label for="bank_name" class="col-md-4 col-form-label text-md-right">Bank:</label>

    <div class="col-md-6">
        <input id="bank_name" type="text" class="form-control @error('bank_name') is-invalid @enderror" name="bank_name" value="{{ old('bank_name', $pettyCash->bank_name ?? null) }}" placeholder="Bank" autofocus>
        @error('bank_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row bank-wrapper" style="display: none">
    <label for="check_number" class="col-md-4 col-form-label text-md-right">Check Number:</label>

    <div class="col-md-6">
        <input id="check_number" type="text" class="form-control @error('check_number') is-invalid @enderror" name="check_number" value="{{ old('check_number', $pettyCash->check_number ?? null) }}" placeholder="Check Number" autofocus>
        @error('check_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $("select").change(function () {
                $("select option:selected").each(function () {
                    if($(this).attr("value") == 'Check') {
                        $('.bank-wrapper').show();
                        $('#bank_name').val("{{ isset($pettyCash) ? $pettyCash->bank_name : null }}");
                        $('#check_number').val("{{ isset($pettyCash) ? $pettyCash->check_number : null }}");
                    } else {
                        $('.bank-wrapper').hide();
                        $('#bank_name').val(null);
                        $('#check_number').val(null);
                    }
                });
            }).change();
        });
    </script>
@endpush
