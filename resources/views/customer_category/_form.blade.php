{{-- Customer Category --}}
<div class="form-group row">
    <label for="category" class="col-md-4 col-form-label text-md-right">Customer Category:</label>

    <div class="col-md-6">
        <input id="category" type="text" class="form-control @error('category') is-invalid @enderror" name="category" value="{{ old('category', $customerCategory->category ?? null) }}" placeholder="Customer Category" autofocus>

        @error('category')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Customer Category --}}