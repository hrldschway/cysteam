<div class="form-group row">
    <label for="title" class="col-md-4 col-form-label text-md-right">Title:</label>

    <div class="col-md-6">
        <input id="title" type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $expenseCategory->title ?? null) }}" placeholder="Title" required autofocus>

        @error('title')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>