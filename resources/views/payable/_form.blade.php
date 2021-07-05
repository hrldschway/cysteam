{{-- Partner --}}
<div class="form-group row">
    <label for="" class="col-md-4 col-form-label text-md-right">Partner:</label>
    <div class="col-md-6">
        <select name="" class="form-control searchable-select @error('') is-invalid @enderror" data-placeholder="Select a Partner.">
                <option value="" ></option>
        </select>

        @error('')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Partner --}}

<div class="form-group row">
    <label for="" class="col-md-4 col-form-label text-md-right">Amount Due:</label>

    <div class="col-md-6">
        <input id="" type="text" class="form-control @error('') is-invalid @enderror" name="" value="" placeholder="Amount Due" required autofocus>

        @error('')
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
            <input type="text" class="form-control datepicker" name="" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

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