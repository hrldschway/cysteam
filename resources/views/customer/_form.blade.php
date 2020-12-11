<div class="form-group row">
    <label for="personnel_name" class="col-md-4 col-form-label text-md-right">Personnel Name:</label>

    <div class="col-md-6">
        <input id="personnel_name" type="text" class="form-control @error('personnel_name') is-invalid @enderror" name="personnel_name" value="{{ old('personnel_name', $customer->personnel_name ?? null) }}"  placeholder="Personnel Name" required autofocus>

        @error('personnel_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

{{-- Municipality --}}
<div class="form-group row">
    <label for="municipality_id" class="col-md-4 col-form-label text-md-right">Municipality:</label>

    <div class="col-md-6 d-inline">
        <select name="municipality_id" class="form-control" id="municipality_id" @if(session()->get('active')) {{ 'disabled' }} @endif>
            <option value="">
                No Selected Municipality
            </option>
            @forelse ($municipalities as $municipality)
                @if(session()->get('active'))
                    <option value="{{ $municipality->id }}" {{ session()->get('active') == $municipality->id ? 'selected' : null }}>
                        {{ ucwords($municipality->name) }}
                    </option>
                    @continue
                @endif
                <option value="{{ $municipality->id }}" {{ (isset($customer) && $customer->municipality_id == $municipality->id ? 'selected' : null) }}>
                    {{ ucwords($municipality->name) }}
                </option>
            @empty
                <option selected="selected" disabled>No Municipality.</option>
            @endforelse
        </select>

        @if(session()->get('active'))
            <input type="hidden" value="{{ session()->get('active') }}" name="municipality_id">
        @endif

        @error('municipality_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>

    <a href="{{ route('municipalities.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Municipality --}}

<div class="form-group row">
    <label for="company" class="col-md-4 col-form-label text-md-right">Company:</label>

    <div class="col-md-6">
        <input id="company" type="text" class="form-control @error('company') is-invalid @enderror" name="company" value="{{ old('company', $customer->company ?? null) }}" placeholder="Company" required autofocus>

        @error('company')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="details" class="col-md-4 col-form-label text-md-right">Company Details:</label>

    <div class="col-md-6">
        <input id="details" type="text" class="form-control @error('details') is-invalid @enderror" name="details" value="{{ old('details', $customer->details ?? null) }}"  placeholder="Company Details (OPTIONAL)" autofocus>

        @error('details')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="address" class="col-md-4 col-form-label text-md-right">Address:</label>

    <div class="col-md-6">
        <input id="address" type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address', $customer->address ?? null) }}"  placeholder="Company Address (OPTIONAL)" autofocus>

        @error('address')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="contact_number" class="col-md-4 col-form-label text-md-right">Contact No:</label>

    <div class="col-md-6">
        <input id="contact_number" type="text" class="form-control @error('contact_number') is-invalid @enderror" name="contact_number" value="{{ old('contact_number', $customer->contact_number ?? null) }}"  placeholder="Contact Number" required autofocus>

        @error('contact_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="email" class="col-md-4 col-form-label text-md-right">Email:</label>

    <div class="col-md-6">
        <input id="email" type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $customer->email ?? null) }}"  placeholder="Email (OPTIONAL)" autofocus>

        @error('email')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="tin" class="col-md-4 col-form-label text-md-right">TIN:</label>

    <div class="col-md-6">
        <input id="tin" type="text" class="form-control @error('address') is-invalid @enderror" name="tin" value="{{ old('tin', $customer->tin ?? null) }}"  placeholder="TIN" required autofocus>

        @error('tin')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="mode_of_payment" class="col-md-4 col-form-label text-md-right">Mode of payment:</label>

    <div class="col-md-6">
        <select name="mode_of_payment" class="form-control" id="mode_of_payment">
            @foreach ($modes as $mode)
                <option value="{{ $mode }}" {{ (isset($customer) && $customer->mode_of_payment == $mode ? 'selected' : null) }}>{{ ucwords($mode) }}</option>
            @endforeach
        </select>

        @error('mode_of_payment')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="credit_limit" class="col-md-4 col-form-label text-md-right">Credit Limit:</label>

    <div class="col-md-6">
        <input id="credit_limit" type="text" class="form-control @error('credit_limit') is-invalid @enderror" name="credit_limit" value="{{ old('credit_limit', $customer->credit_limit ?? null) }}"  placeholder="Credit Limit" disabled required autofocus>

        @error('credit_limit')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>

<script>

    $("#mode_of_payment").change(function() {
        let mode_of_payment = $("#mode_of_payment option:selected").val();
    
        enableCreditLimit(mode_of_payment);
    })

    enableCreditLimit($('#mode_of_payment').val());

    function enableCreditLimit(value) {
        if(value == 'Credit') {
            $('#credit_limit').prop("disabled", false);
        } else {
            $('#credit_limit').val('');
            $('#credit_limit').prop("disabled", true);
        }
    }
</script>
