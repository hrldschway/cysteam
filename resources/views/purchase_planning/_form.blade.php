<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">From Date:</label>

    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker @error('from_at') is-invalid @enderror" name="from_at" value="{{ old('from_at', isset($purchasePlanning) ? date('m/d/Y', strtotime($purchasePlanning->from_at)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('from_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">To Date:</label>

    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker @error('to_at') is-invalid @enderror" name="to_at" value="{{ old('to_at', isset($purchasePlanning) ? date('m/d/Y', strtotime($purchasePlanning->to_at)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('to_at')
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
        <textarea id="description" placeholder="Enter description." class="form-control @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $purchasePlanning->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>