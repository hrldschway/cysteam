{{-- Personnel Name --}}
<div class="form-group row">
    <label for="personnel_name" class="col-md-4 col-form-label text-md-right">Personnel Name:</label>

    <div class="col-md-6">
        <input id="personnel_name" type="text" class="form-control @error('personnel_name') is-invalid @enderror" name="personnel_name" value="{{ old('personnel_name', $customer->personnel_name ?? null) }}"  placeholder="Personnel Name"  autofocus>

        @error('personnel_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Personnel Name --}}