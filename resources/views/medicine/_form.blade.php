{{-- Name --}}
<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $medicine->name ?? null) }}" placeholder="Name" required autofocus>

        @error('name')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Name --}}

{{-- Generic Name --}}
<div class="form-group row">
    <label for="generic_name" class="col-md-4 col-form-label text-md-right">Generic Name:</label>

    <div class="col-md-6">
        <input id="generic_name" type="text" class="form-control @error('generic_name') is-invalid @enderror" name="generic_name" value="{{ old('generic_name', $medicine->generic_name ?? null) }}" placeholder="Generic Name" required autofocus>

        @error('generic_name')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Generic Name --}}

{{-- Brand --}}
<div class="form-group row">
    <label for="brand_id" class="col-md-4 col-form-label text-md-right">Brand:</label>

    <div class="col-md-6 d-inline">
        <select name="brand_id" class="form-control" id="brand_id" @if(session()->get('active')) {{ 'disabled' }} @endif>
            <option value="">
                No Selected Brand
            </option>
            @forelse ($brands as $brand)
                @if (session()->get('active'))
                    <option value="{{ $brand->id }}" {{ session()->get('active') == $brand->id ? 'selected' : null }}>
                        {{ ucwords($brand->name) }}
                    </option>
                    @continue
                @endif
                <option value="{{ $brand->id }}" {{ isset($medicine) && $medicine->brand_id == $brand->id ? 'selected' : null }}>
                    {{ ucwords($brand->name) }}
                </option>
            @empty
                <option value="selected" disabled>No Brand.</option>
            @endforelse
        </select>

        @if(session()->get('active'))
            <input type="hidden" value="{{ session()->get('active') }}" name="brand_id">
        @endif

        @error('brand_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('brands.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Brand --}}

{{-- Effects --}}
<div class="form-group row">
    <label for="effects" class="col-md-4 col-form-label text-md-right">Effects:</label>

    <div class="col-md-6">
        <input id="effects" type="text" class="form-control @error('effects') is-invalid @enderror" name="effects" value="{{ old('effects', $medicine->effects ?? null) }}" placeholder="Effects (OPTIONAL)">

        @error('effects')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Effects --}}

{{-- Item Price --}}
<div class="form-group row">
    <label for="item_price" class="col-md-4 col-form-label text-md-right">Item Price:</label>

    <div class="col-md-6">
        <input id="item_price" type="text" class="form-control @error('item_price') is-invalid @enderror" name="item_price" value="{{ old('item_price', $medicine->item_price ?? null) }}" placeholder="Item Price" required autofocus>

        @error('item_price')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Item Price --}}

{{-- Costing Method --}}
<div class="form-group row">
    <label for="costing_method" class="col-md-4 col-form-label text-md-right">Costing Method:</label>

    <div class="col-md-6">
        <select name="costing_method" class="form-control" id="costing_method">
            @foreach ($costingMethods as $costingMethod)
                <option value="{{ $costingMethod }}" {{ (isset($medicine) && $medicine->costing_method == $costingMethod ? 'selected' : null) }}>{{ ucwords($costingMethod) }}</option>
            @endforeach
        </select>

        @error('costing_method')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Costing Method --}}

{{-- Category --}}
<div class="form-group row">
    <label for="category" class="col-md-4 col-form-label text-md-right">Category:</label>

    <div class="col-md-6">
        <select name="category" class="form-control" id="category">
            @foreach ($categories as $category)
                <option value="{{ $category }}" {{ (isset($medicine) && $medicine->category == $category ? 'selected' : null) }}>{{ ucwords($category) }}</option>
            @endforeach
        </select>

        @error('category')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Category --}}

{{-- Reorder Point --}}
<div class="form-group row">
    <label for="reorder_point" class="col-md-4 col-form-label text-md-right">Reorder Point:</label>

    <div class="col-md-6">
        <input id="reorder_point" type="text" class="form-control @error('reorder_point') is-invalid @enderror" name="reorder_point" value="{{ old('reorder_point', $medicine->reorder_point ?? null) }}" placeholder="Reorder Point">

        @error('reorder_point')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Reorder Point --}}

{{-- Is Prescribed --}}
<div class="form-group row">
    <div class="col-md-6 offset-md-4">
        <div class="form-check">
            <input type="hidden" name="is_prescribed" value="0">
            <input class="form-check-input" id="is_prescribed" type="checkbox" name="is_prescribed" value="1" @if(old('is_prescribed', $medicine->is_prescribed ?? 0)) checked @endif>
            <label class="form-check-label" for="is_prescribed">
                Prescribed
            </label>
        </div>
    </div>
</div>
{{-- Is Prescribed --}}

