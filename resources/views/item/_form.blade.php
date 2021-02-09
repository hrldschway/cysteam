{{-- Category --}}
<div class="form-group row">
    <label for="category_id" class="col-md-4 col-form-label text-md-right">Category:</label>

    <div class="col-md-6 d-inline">
        <select name="category_id" class="form-control jquery-select2-customer" id="category_id" data-placeholder="Select a category.">
            <option value="" name="category_id">No Selected Category</option>
            @forelse ($categories as $category)
                <option value="{{ $category->id }}" {{ isset($item) && $item->category_id == $category->id ? 'selected' : null }} @if(session('categoryId') && session('categoryId') == $category->id) selected @endif>
                    {{ ucwords($category->name) }}
                </option>
            @endforeach
        </select>

        @error('category_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('categories.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Category --}}

{{-- Section --}}
<div class="form-group row">
    <label for="section_id" class="col-md-4 col-form-label text-md-right">Section:</label>

    <div class="col-md-6 d-inline">
        <select name="section_id" class="form-control jquery-select2-customer" id="section_id" data-placeholder="Select a section.">
            <option value="" name="section_id">No Selected Section</option>
            @forelse ($sections as $section)
                <option value="{{ $section->id }}" {{ isset($item) && $item->section_id == $section->id ? 'selected' : null }} @if(session('sectionId') && session('sectionId') == $section->id) selected @endif>
                    {{ ucwords($section->name) }}
                </option>
            @endforeach
        </select>

        @error('section_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('sections.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Section --}}

{{-- Name --}}
<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $item->name ?? null) }}" placeholder="Name" required autofocus>

        @error('name')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Name --}}

{{-- Price --}}
<div class="form-group row">
    <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>

    <div class="col-md-6">
        <input id="price" type="text" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price', $item->price ?? null) }}" placeholder="Item Price" required autofocus>

        @error('price')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Price --}}

{{-- Costing Method --}}
<div class="form-group row">
    <label for="costing_method" class="col-md-4 col-form-label text-md-right">Costing Method:</label>

    <div class="col-md-6">
        <select name="costing_method" class="form-control" id="costing_method">
            @foreach ($costingMethods as $costingMethod)
                <option value="{{ $costingMethod }}" {{ (isset($item) && $item->costing_method == $costingMethod ? 'selected' : null) }}>{{ ucwords($costingMethod) }}</option>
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

{{-- Reorder Point --}}
<div class="form-group row">
    <label for="reorder_point" class="col-md-4 col-form-label text-md-right">Reorder Point:</label>

    <div class="col-md-6">
        <input id="reorder_point" type="text" class="form-control @error('reorder_point') is-invalid @enderror" name="reorder_point" value="{{ old('reorder_point', $item->reorder_point ?? null) }}" placeholder="Reorder Point">

        @error('reorder_point')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Reorder Point --}}

{{-- Unit Of Measurement --}}
<div class="form-group row">
    <label for="unit_of_measurement" class="col-md-4 col-form-label text-md-right">Unit Of Measurement:</label>

    <div class="col-md-6">
        <select name="unit_of_measurement" class="form-control" id="unit_of_measurement">
            @foreach ($unitOfMeasurements as $unitOfMeasurement)
                <option value="{{ $unitOfMeasurement }}" {{ (isset($item) && $item->unit_of_measurement == $unitOfMeasurement ? 'selected' : null) }}>{{ str_replace('_', ' ', App\Enums\UnitOfMeasurement::getKey($unitOfMeasurement)) }} - ({{ ucwords($unitOfMeasurement) }})</option>
            @endforeach
        </select>

        @error('unit_of_measurement')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Unit Of Measurement --}}

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#unit_of_measurement').select2({
                placeholder: 'Select a unit of measurement.',
                width: 'resolve',
                allowClear: true,
                dropdownAutoWidth: true,
            });
        });

        $('#item').on("select2:select", function (e) {
            let item = $('#item').select2().val();
            fetch_data(item);
        });
    </script>
@endpush