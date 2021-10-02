<div class="form-group row">
    <label for="title" class="col-md-4 col-form-label text-md-right">Title:</label>

    <div class="col-md-6">
        <input id="title" type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $announcement->title ?? null) }}" placeholder="Enter Title" required autofocus>

        @error('title')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="details" class="col-md-4 col-form-label text-md-right">Details:</label>

    <div class="col-md-6">
        <textarea id="details" placeholder="Enter details." class="form-control @error('details') is-invalid @enderror" rows="3" name="details">{{ old('details', $announcement->details ?? null) }}</textarea>

        @error('details')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>