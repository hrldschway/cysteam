<form class="form-app-create" method="POST" wire:submit.prevent="save">
    @csrf

    <div class="form-group row">
        <label for="modifier.name" class="col-md-4 col-form-label text-md-right">
            Name:
        </label>

        <div class="col-md-6">
            <input wire:model="modifier.name" id="modifier.name" type="text" class="form-control
                @error('modifier.name') is-invalid @enderror" name="modifier.name"
                value="{{ old('modifier.name', $modifier->name ?? null) }}" placeholder="Name" required autofocus>

            @error('modifier.name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>
    </div>

    <div class="form-group row mb-0">
        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary btn-app-create">
                @if($modifier->id) Update @else Create @endif
            </button>
        </div>
    </div>
</form>
