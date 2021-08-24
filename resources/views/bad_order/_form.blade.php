<div class="form-group row">
  <label for="gender" class="col-md-4 col-form-label text-md-right">Customer:</label>

  <div class="col-md-6">
      <select name="customer_id" class="form-control searchable-select" id="customer_id" data-placeholder="Select customer" required>
          <option value=""></option>
          @foreach ($customers as $customer)
              <option value="{{ $customer->id }}" {{ (isset($badOrder) && $badOrder->customer_id == $customer->id ? 'selected' : null) }}>{{ ucwords($customer->name) }}</option>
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
  <label class="col-md-4 col-form-label text-md-right">Date:</label>

  <div class="col-md-6">
      <div class="input-group date">
          <input type="text" class="form-control datepicker @error('date') is-invalid @enderror" name="date" value="{{ old('date', isset($badOrder) ? date('m/d/Y', strtotime($badOrder->date)) : date('m/d/Y')) }}" readonly placeholder="Select date" required/>
          <div class="input-group-append">
              <span class="input-group-text">
                  <i class="la la-calendar-check-o"></i>
              </span>
          </div>

          @error('date')
              <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
              </span>
          @enderror
      </div>
  </div>
</div>

{{-- <div class="form-group row">
  <label class="col-md-4 col-form-label text-md-right">Date</label>

  <div class="col-md-6">
      <div class="input-group date">
          <input type="text" class="form-control datepicker @error('date') is-invalid @enderror" name="date" readonly placeholder="Select date" required/>
          <div class="input-group-append">
              <span class="input-group-text">
                  <i class="la la-calendar-check-o"></i>
              </span>
          </div>

          @error('date')
              <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
              </span>
          @enderror
      </div>
  </div>
</div> --}}
