<div class="form-group row">
    <label for="first_name" class="col-md-4 col-form-label text-md-right">First Name:</label>

    <div class="col-md-6">
        <input id="first_name" type="text" class="form-control @error('first_name') is-invalid @enderror" name="first_name" value="{{ old('first_name', $employee->first_name ?? null) }}"  placeholder="First Name" required autofocus>

        @error('first_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="middle_name" class="col-md-4 col-form-label text-md-right">Middle Name:</label>

    <div class="col-md-6">
        <input id="middle_name" type="text" class="form-control @error('middle_name') is-invalid @enderror" name="middle_name" value="{{ old('middle_name', $employee->middle_name ?? null) }}"  placeholder="Middle Name" autofocus>

        @error('middle_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="last_name" class="col-md-4 col-form-label text-md-right">Last Name:</label>

    <div class="col-md-6">
        <input id="last_name" type="text" class="form-control @error('last_name') is-invalid @enderror" name="last_name" value="{{ old('last_name', $employee->last_name ?? null) }}"  placeholder="Last Name" required autofocus>

        @error('last_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="gender" class="col-md-4 col-form-label text-md-right">Gender:</label>

    <div class="col-md-6">
        <select name="gender" class="form-control clearable-searchable-select" id="gender" data-placeholder="Select gender">
            <option value=""></option>
            @foreach ($genders as $gender)
                <option value="{{ $gender }}" {{ (isset($employee) && $employee->gender == $gender ? 'selected' : null) }}>{{ ucwords($gender) }}</option>
            @endforeach
        </select>

        @error('gender')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Birthday:</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker" name="birthday" 
                @isset($employee)
                    @if ($employee->birthday)
                        value="{{ old('birthday', isset($employee) ? date('m/d/Y', strtotime($employee->birthday)) : '') }}"
                    @endif
                @endisset
            placeholder="Select birthday"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('birthday')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group row">
    <label for="contact_number" class="col-md-4 col-form-label text-md-right">Contact No.:</label>

    <div class="col-md-6">
        <input id="contact_number" type="text" class="form-control @error('contact_number') is-invalid @enderror" name="contact_number" value="{{ old('contact_number', $employee->contact_number ?? null) }}"  placeholder="Contact Number" autofocus>

        @error('contact_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="address" class="col-md-4 col-form-label text-md-right">Address:</label>

    <div class="col-md-6">
        <input id="address" type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address', $employee->address ?? null) }}"  placeholder="Address" autofocus>

        @error('address')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>