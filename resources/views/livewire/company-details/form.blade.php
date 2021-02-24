{{-- Input Field --}}
<div class="form-group row">
    <label for="{{ Str::slug($selectedType) }}" class="col-md-4 col-form-label text-md-right">{{ $selectedType }}</label>
    <div class="col-md-6">
        @if($selectedType == App\Enums\CompanyDetailType::LOGO())
            <input class="form-control-file @error(Str::slug($selectedType)) is-invalid @enderror" type="file" name="{{ Str::slug($selectedType) }}" accept="content/*" placeholder="{{ $selectedType }}">
        @elseif($selectedType == App\Enums\CompanyDetailType::ADDRESS())
            <textarea id="{{ Str::slug($selectedType) }}" placeholder="{{ $selectedType }}" class="form-control @error(Str::slug($selectedType)) is-invalid @enderror" rows="3" name="{{ Str::slug($selectedType) }}">{{ old(Str::slug($selectedType), $companyDetail->content ?? null) }}</textarea>
        @else
            <input id="{{ Str::slug($selectedType) }}" type="text" class="form-control @error(Str::slug($selectedType)) is-invalid @enderror" name="{{ Str::slug($selectedType) }}" value="{{ old('content', $companyDetail->content ?? null) }}" placeholder="{{ $selectedType }}">
        @endif

        @error(Str::slug($selectedType))
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>