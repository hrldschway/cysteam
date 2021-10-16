<div class="form-group row">
    <label for="title" class="col-xl-4 col-form-label">Title:</label>

    <div class="col-xl-12">
        <input id="title" type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $announcement->title ?? null) }}" placeholder="Enter Title" required autofocus>

        @error('title')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="details" class="col-xl-4 col-form-label">Details:</label>

    <div class="col-xl-12">
        <textarea id="details" placeholder="Enter details." class="form-control @error('details') is-invalid @enderror" rows="3" name="details">{{ old('details', $announcement->details ?? null) }}</textarea>

        @error('details')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>