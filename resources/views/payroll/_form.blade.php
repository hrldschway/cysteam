<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $payroll->name ?? null) }}" placeholder="Enter Name" required autofocus>

        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Start Date:</label>

    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker @error('start_at') is-invalid @enderror" name="start_at" value="{{ old('start_at', isset($payroll) ? date('m/d/Y', strtotime($payroll->start_at)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('start_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">End Date:</label>

    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker @error('end_at') is-invalid @enderror" name="end_at" value="{{ old('end_at', isset($payroll) ? date('m/d/Y', strtotime($payroll->end_at)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('end_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <textarea id="description" placeholder="Enter description." class="form-control @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $payroll->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>