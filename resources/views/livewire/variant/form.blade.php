<form class="form-app-create" method="POST" wire:submit.prevent="save">
    @csrf

    <div class="form-group row">
        <label for="variant.name" class="col-md-4 col-form-label text-md-right">
            Name:
        </label>

        <div class="col-md-6">
            <input wire:model="variant.name" id="variant.name" type="text" class="form-control
                @error('variant.name') is-invalid @enderror" name="variant.name"
                value="{{ old('variant.name', $variant->name ?? null) }}"
                placeholder="Name" required autofocus>

            @error('variant.name')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <div class="form-group row">
        <label for="variant.acronym" class="col-md-4 col-form-label text-md-right">
            Acronym:
        </label>

        <div class="col-md-6">
            <input wire:model="variant.acronym" id="variant.acronym" type="text" class="form-control
                @error('variant.acronym') is-invalid @enderror" name="variant.acronym"
                value="{{ old('variant.acronym', $variant->acronym ?? null) }}"
                placeholder="Acronym" required autofocus>

            @error('variant.acronym')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <div class="form-group row">
        <label for="variant.price" class="col-md-4 col-form-label text-md-right">
            Price:
        </label>

        <div class="col-md-6">
            <input wire:model="variant.price" id="variant.price" type="text"
                class="form-control text-right @error('variant.price') is-invalid @enderror"
                name="variant.price" value="{{ old('variant.price', $variant->price ?? null) }}"
                placeholder="Price" required>

            @error('variant.price')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <div class="form-group row mb-0">
        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary btn-app-create">
                @if($variant->id) Update @else Create @endif
            </button>
        </div>
    </div>
</form>
