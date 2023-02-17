{{-- First Name --}}
<div class="form-group row">
    <label for="first_name" class="col-md-4 col-form-label text-md-right">First Name:</label>

    <div class="col-md-6">
        <input id="first_name" type="text" class="form-control @error('first_name') is-invalid @enderror" name="first_name" value="{{ old('first_name', $customer->first_name ?? null) }}"  placeholder="First Name"  autofocus>

        @error('first_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- First Name --}}

{{-- Middle Name --}}
<div class="form-group row">
    <label for="middle_name" class="col-md-4 col-form-label text-md-right">Middle Name:</label>

    <div class="col-md-6">
        <input id="middle_name" type="text" class="form-control @error('middle_name') is-invalid @enderror" name="middle_name" value="{{ old('middle_name', $customer->middle_name ?? null) }}"  placeholder="Middle Name (OPTIONAL)">

        @error('middle_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Middle Name --}}

{{-- Last Name --}}
<div class="form-group row">
    <label for="last_name" class="col-md-4 col-form-label text-md-right">Last Name:</label>

    <div class="col-md-6">
        <input id="last_name" type="text" class="form-control @error('last_name') is-invalid @enderror" name="last_name" value="{{ old('last_name', $customer->last_name ?? null) }}"  placeholder="Last Name">

        @error('last_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Last Name --}}