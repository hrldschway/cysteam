<div class="form-group row">
    <label for="gender" class="col-md-4 col-form-label text-md-right">Customer:</label>
  
    <div class="col-md-6">
        <select name="customer_id" class="form-control searchable-select" id="customer_id" data-placeholder="Select customer" required>
            <option value=""></option>
            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" {{ (isset($borrower) && $borrower->customer_id == $customer->id ? 'selected' : null) }}>{{ ucwords($customer->name) }}</option>
            @endforeach
        </select>
  
        @error('customer_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
  </div>

  <div class="form-group row">
    <label for="mobile_number" class="col-md-4 col-form-label text-md-right">Mobile Number:</label>

    <div class="col-md-6">
        <input id="mobile_number" type="text" class="form-control @error('mobile_number') is-invalid @enderror" name="mobile_number" value="{{ old('mobile_number', $borrower->mobile_number ?? null) }}" placeholder="Mobile Number" required autofocus>

        @error('mobile_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="email" class="col-md-4 col-form-label text-md-right">Email:</label>

    <div class="col-md-6">
        <input id="email" type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $borrower->email ?? null) }}" placeholder="Mobile Number" required autofocus>

        @error('email')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="landline_number" class="col-md-4 col-form-label text-md-right">Landline Number:</label>

    <div class="col-md-6">
        <input id="landline_number" type="text" class="form-control @error('landline_number') is-invalid @enderror" name="landline_number" value="{{ old('landline_number', $borrower->landline_number ?? null) }}" placeholder="Landline Number">

        @error('landline_number')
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
            <input type="text" class="form-control datepicker @error('date_of_birth') is-invalid @enderror" name="date_of_birth" value="{{ old('date_of_birth', isset($borrower) ? date('m/d/Y', strtotime($borrower->date_of_birth)) : date('m/d/Y')) }}" readonly placeholder="Select date" required/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>

            @error('date_of_birth')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group row">
    <label for="working_status" class="col-md-4 col-form-label text-md-right">Working Status:</label>

    <div class="col-md-6">
        <select name="working_status" class="form-control searchable-select" id="working_status" data-placeholder="Select a pay type.">
            @foreach ($workingStatuses as $workingStatus)
                <option value="{{ $workingStatus }}" {{ (isset($borrower) && $borrower->working_status == $workingStatus ? 'selected' : null) }}>{{ ucwords($workingStatus) }}</option>
            @endforeach
        </select>

        @error('working_status')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <textarea id="description" placeholder="Enter description." class="form-control @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $borrower->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>