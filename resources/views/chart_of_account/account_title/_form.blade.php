<div class="form-group row">
    <label for="parent_id" class="col-md-4 col-form-label text-md-right">Chart Of Account:</label>

    <a href="{{ route('chartOfAccounts.show', $chartOfAccount->id) }}" class="col-md-4 col-form-label">
        {{ $chartOfAccount->name }}
    </a>
</div>
<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $accountTitle->name ?? null) }}"  placeholder="Name" required autofocus>

        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
