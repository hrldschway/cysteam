{{-- <div class="form-group row">
    <label for="customer_id" class="col-md-4 col-form-label text-md-right">Customer:</label>

    <div class="col-md-6">
        <select name="customer_id" class="form-control @error('customer_id') is-invalid @enderror" id="customer_id">
            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" {{ (isset($debt) && $debt->customer_id == $customer->id ? 'selected' : null) }}>{{ ucwords($customer->company) }} ({{ $customer->personnel_name }})</option>
            @endforeach
        </select>

        @error('customer_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
    <a href="{{ route('customers.create', [request()->session()->flash('from', request()->route()->getName())]) }}" class="ml-4 btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus float-right"></i>
    </a>
</div> --}}

<div class="form-group row">
    <label for="customer_id" class="col-md-4 col-form-label text-md-right">Customer:</label>

    <div class="col-md-6">
        <select name="customer_id" class="form-control @error('customer_id') is-invalid @enderror" id="customer_id" @if(Session::has('fromModelId')) {{ 'disabled' }} @endif>
            @forelse ($customers as $customer)
                @if(Session::has('fromModelId'))
                    <option value="{{ $customer->id }}" {{ Session::get('fromModelId') == $customer->id ? 'selected' : null }}>
                        {{ ucwords($customer->company) }} ({{ $customer->personnel_name }})
                    </option>
                    @continue
                @endif
                <option value="{{ $customer->id }}" {{ (isset($debt) && $debt->customer_id == $customer->id ? 'selected' : null) }} @if(session('customerId') && session('customerId') == $customer->id) selected @endif @if(request('customerId') && request('customerId') == $customer->id) selected @endif>
                    {{ ucwords($customer->company) }} ({{ $customer->personnel_name }})
                </option>
            @empty
                <option selected="selected" disabled>No Customer.</option>
            @endforelse
        </select>

        @if(Session::has('fromModelId'))
            <input type="hidden" name="customer_id" value="{{ Session::get('fromModelId') }}">
        @endif

        @error('customer_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
    <a href="{{ route('customers.create', [request()->session()->flash('from', request()->route()->getName())]) }}" class="ml-4 btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus float-right"></i>
    </a>
</div>

<div class="form-group row">
    <label for="amount_due" class="col-md-4 col-form-label text-md-right">Amount Due:</label>

    <div class="col-md-6">
        <input id="amount_due" type="text" class="form-control @error('amount_due') is-invalid @enderror" name="amount_due" value="{{ old('amount_due', $debt->amount_due ?? null) }}" placeholder="Amount Due" required autofocus>

        @error('amount_due')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Due Date</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker" name="due_date_at" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('due_date_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- 
<div class="form-group row">
    <label for="due_date_at" class="col-md-4 col-form-label text-md-right">Due Date:</label>

    <div class="col-md-6">
        <input id="due_date_at" type="date" class="form-control @error('due_date_at') is-invalid @enderror" name="due_date_at" value="{{ old('due_date_at', $debt->due_date_at ?? date('Y-m-d')) }}" placeholder="Due Date" required autofocus>

        @error('due_date_at')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div> --}}

<div class="form-group row">
    <label for="remarks" class="col-md-4 col-form-label text-md-right">Remarks:</label>

    <div class="col-md-6">
    <textarea id="remarks" placeholder="Enter Remarks" class="form-control @error('remarks') is-invalid @enderror" rows="3" name="remarks">{{ old('remarks', $debt->remarks ?? null) }}</textarea>
    @error('remarks')
        <span class="invalid-feedback ml-4" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#customer_id').select2({
                placeholder: 'Select a customer.',
                width: 'resolve',
                allowClear: true,
                dropdownAutoWidth: true,
            });
        });

        $('#customer_id').on("select2:select", function (e) {
            let customer = $('#customer_id').select2().val();
            fetch_data(customer);
        });
    </script>
@endpush