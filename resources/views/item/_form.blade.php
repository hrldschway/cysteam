{{-- Name --}}
<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>
    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
            name="name" value="{{ old('name', $item->name ?? null) }}" 
            placeholder="Name" required>
        @error('name')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Name --}}

{{-- Item Code --}}
<div class="form-group row">
    <label for="item_code" class="col-md-4 col-form-label text-md-right">Item Code:</label>

    <div class="col-md-6">
        <input id="item_code" type="text" class="form-control @error('item_code') is-invalid @enderror" 
            name="item_code" value="{{ old('item_code', $item->item_code ?? null) }}" 
            placeholder="Item Code (Optional)">

        @error('item_code')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Item Code --}}

{{-- Box Code --}}
<div class="form-group row">
    <label for="box_code" class="col-md-4 col-form-label text-md-right">Box Code:</label>

    <div class="col-md-6">
        <input id="box_code" type="text" class="form-control @error('box_code') is-invalid @enderror" 
            name="box_code" value="{{ old('box_code', $item->box_code ?? null) }}" 
            placeholder="Box Code (Optional)">

        @error('box_code')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Box Code --}}

{{-- Package Code --}}
<div class="form-group row">
    <label for="package_code" class="col-md-4 col-form-label text-md-right">Package Code:</label>

    <div class="col-md-6">
        <input id="package_code" type="text" class="form-control @error('package_code') is-invalid @enderror" 
            name="package_code" value="{{ old('package_code', $item->package_code ?? null) }}" 
            placeholder="Package Code (Optional)">

        @error('package_code')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Package Code --}}

{{-- Price --}}
<div class="form-group row d-flex align-items-center">
    <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>

    <div class="col-md-6">
        <div class="input-group">
            <input id="price" type="text" class="form-control @error('price') is-invalid @enderror" 
                name="price" value="{{ old('price', $item->price ?? null) }}"
                placeholder="Item Price" oninput="validatePrice(this);" required>
            <div class="input-group-append">
                <span class="input-group-text" data-toggle="tooltip" title="Input Price without Tax">
                    <i class="fa fa-question-circle text-primary"></i>
                </span>
            </div>

            @error('price')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <small id="price-with-tax" class="form-text text-muted d-block">
            Price with tax: ₱ 
            @isset($item)
                {{ $item->price_with_tax }}
            @endisset
        </small>
    </div>
</div>
{{-- Price --}}


{{-- Item Type --}}
<div class="form-group row">
    <label for="item_type" class="col-md-4 col-form-label text-md-right">Item Type:</label>

    <div class="col-md-6">
        <select name="item_type" class="form-control @error('item_type') is-invalid @enderror" id="item_type">
            <option value=""></option>
            @foreach ($itemTypes as $itemType)
                <option value="{{ $itemType }}" 
                    {{ (old('item_type', $item->item_type ?? null) == $itemType 
                    ? 'selected' : null) }}>
                    {{ ucwords($itemType) }}
                </option>
            @endforeach
        </select>

        @error('item_type')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Item Type --}}

{{-- Costing Method --}}
<div class="form-group row">
    <label for="costing_method" class="col-md-4 col-form-label text-md-right">Costing Method:</label>

    <div class="col-md-6">
        <div wire:ignore>
            <select name="costing_method" class="form-control" id="costing_method">
                @foreach ($costingMethods as $costingMethod)
                    <option value="{{ $costingMethod }}" 
                        @if(old('costing_method', $item->costing_method ?? null) == $costingMethod) selected @endif>
                        {{ ucwords($costingMethod) }}
                    </option>
                @endforeach
            </select>
        </div>

        @error('costing_method')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Costing Method --}}

{{-- Reorder Point --}}
<div class="form-group row" id="reorder-point-form">
    <label for="reorder_point" class="col-md-4 col-form-label text-md-right">Reorder Point:</label>

    <div class="col-md-6">
        <input id="reorder_point" type="text" class="form-control @error('reorder_point') is-invalid @enderror" 
            name="reorder_point" value="{{ old('reorder_point', $item->reorder_point ?? null) }}" 
            placeholder="Reorder Point (Optional)">
        <small class="form-text text-muted d-block font-italic">
            A reorder point is the unit quantity that triggers the purchase of a particular stock item.
        </small>
        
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
        <select name="unit_of_measurement" class="form-control @error('unit_of_measurement') is-invalid @enderror" id="unit_of_measurement">
            <option val=""></option>
            @foreach ($unitOfMeasurements as $unitOfMeasurement)
                <option value="{{ $unitOfMeasurement }}" @if(old('unit_of_measurement', 
                    $item->unit_of_measurement ?? null) == $unitOfMeasurement) selected @endif>
                    {{ str_replace('_', ' ', App\Enums\UnitOfMeasurement::getKey($unitOfMeasurement)) }} 
                    - ({{ ucwords($unitOfMeasurement) }})
                </option>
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

{{-- Category --}}
<div class="form-group row">
    <label for="category_id" class="col-md-4 col-form-label text-md-right">Category:</label>

    <div class="col-md-6 d-inline">
        <div wire:ignore>
            <select wire:model="category_id" id="category" name="category_id" 
                value="{{ old('category_id', $item->category_id ?? null) }}"></select>
        </div>

        @error('category_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('categories.create', ['from' => isset($item) && $item ? route('items.edit', $item->id) : route('items.create'), 
        'sectionId' => isset($item) && $item->section_id ? $item->section_id : request()->sectionId, 
        'brandId' => isset($item) && $item->brand_id ? $item->brand_id : request()->brandId
        ]) }}" class="btn-sm btn-light">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Category --}}

{{-- Section --}}
<div class="form-group row">
    <label for="section_id" class="col-md-4 col-form-label text-md-right">Section:</label>

    <div class="col-md-6 d-inline">
        <select wire:model="section_id" id="section" name="section_id"
            value="{{ old('section_id', $item->section_id ?? null) }}">
        </select>

        @error('section_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('sections.create', ['from' => isset($item) && $item ? route('items.edit', $item->id) : route('items.create'), 
        'categoryId' => isset($item) && $item->category_id ? $item->category_id : request()->categoryId, 
        'brandId' => isset($item) && $item->brand_id ? $item->brand_id : request()->brandId]) }}" class="btn-sm btn-light">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Section --}}

{{-- Brand --}}
<div class="form-group row">
    <label for="brand_id" class="col-md-4 col-form-label text-md-right">Brand:</label>

    <div class="col-md-6 d-inline">
        <div wire:ignore>
            <select wire:model="brand_id" id="brand" name="brand_id"
                value="{{ old('brand_id', $item->brand_id ?? null) }}"></select>
        </div>

        @error('brand_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('brands.create', ['from' => isset($item) && $item ? route('items.edit', $item->id) : route('items.create'), 
        'sectionId' => isset($item) && $item->section_id ? $item->section_id : request()->sectionId, 
        'categoryId' => isset($item) && $item->category_id ? $item->category_id : request()->categoryId]) }}" class="btn-sm btn-light">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Brand --}}

{{-- Months before expiration --}}
<div class="form-group row">
    <label for="duration_before_expiration" class="col-md-4 col-form-label text-md-right">Months before expiration:</label>

    <div class="col-md-6">
        <input id="duration_before_expiration" type="text" class="form-control @error('duration_before_expiration') is-invalid @enderror" 
            name="duration_before_expiration" value="{{ old('duration_before_expiration', $item->duration_before_expiration ?? null) }}" 
            placeholder="Month/s to notify before expiration (Optional)">

        @error('duration_before_expiration')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Months before expiration --}}

{{-- Supplier --}}
<div class="form-group row">
    <label for="supplier_id" class="col-md-4 col-form-label text-md-right">Supplier:</label>

    <div class="col-md-6">
        <select name="supplier_id" class="form-control @error('supplier_id') is-invalid @enderror" id="supplier_id">
            <option val=""></option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}">
                    {{ $supplier->name }}
                </option>
            @endforeach
        </select>

        @error('supplier_id')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('suppliers.create') }}" class="btn-sm btn-light" target="_blank">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Supplier --}}

<div class="supplier-wrapper" style="display: none">
    {{-- Price --}}
    <div class="form-group row">
        <label for="supplier_price" class="col-md-4 col-form-label text-md-right">Supplier Price:</label>

        <div class="col-md-6">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">₱</span>
                </div>
                <input id="supplier_price" type="text" class="form-control @error('supplier_price') is-invalid @enderror" 
                    name="supplier_price" placeholder="Supplier Price.">
                    @error('supplier_price')
                        <span class="invalid-feedback mr-2" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
            </div>
        </div>
    </div>
    {{-- Price --}}

    {{-- Supplier Remarks --}}
    <div class="form-group row">
        <label for="supplier_remarks" class="col-md-4 col-form-label text-md-right">Supplier Remarks:</label>

        <div class="col-md-6">
        <textarea id="supplier_remarks" name="supplier_remarks" rows="3" placeholder="Enter supplier remarks."
            class="form-control @error('supplier_remarks') is-invalid @enderror"></textarea>

        @error('supplier_remarks')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
        </div>
    </div>
    {{-- Supplier Remarks --}}
</div>

{{-- Is Promo --}}
<div class="form-group row">
    <label for="is_promo" class="col-md-4 col-form-label text-md-right">Is Promo Item:</label>
    <div class="col-md-6">
        <div class="form-check form-control border-0">
            <input type="hidden" name="is_promo" value="0">
            <input name="is_promo" id="is_promo" value="1" class="form-check-input" type="checkbox"
                @if(old('is_promo', $item->is_promo ?? false)) checked @endif>
        </div>
    </div>
</div>
{{-- Is Promo --}}

{{-- Is Available --}}
<div id="is-available-form" class="form-group row">
    <label for="is_available" class="col-md-4 col-form-label text-md-right">Is Available:</label>
    <div class="col-md-6">
        <div class="form-check form-control border-0">
            <input type="hidden" name="is_available" value="0">
            <input name="is_available" id="is_available" value="1" type="checkbox" class="form-check-input"
                @if(old('is_available', $item->is_available ?? true)) checked @endif>
        </div>
    </div>
</div>
{{-- Is Available --}}

@push('scripts')
    <script>
        $(document).ready(function() {
            renderUnitOfMeasurementsSelect();
            renderCostingMethodsSelect();
            renderBrandsSelect();
            renderCategoriesSelect();
            renderSectionsSelect();
            renderItemTypesSelect();
            renderSuppliersSelect();
            checkIsPromoItem();
        });

        function renderUnitOfMeasurementsSelect()
        {
            $('#unit_of_measurement').select2({
                'val': null,
                placeholder: 'Select a unit of measurement. (Optional)',
                width: '100%',
            });
        }

        function renderCostingMethodsSelect()
        {
            $('#costing_method').select2({
                'val': null,
                placeholder: 'Select a costing method.',
                width: '100%',
            });
        }

        function renderSuppliersSelect()
        {
            $('#supplier_id').select2({
                'val': null,
                placeholder: 'Select a supplier. (Optional)',
                width: '100%',
                allowClear: true,
            });
        }

        $('#supplier_id').on('change', function (e) {
            $('.supplier-wrapper').show();
        });

        function renderBrandsSelect()
        {
            $('#brand').select2({
                placeholder: 'Select a brand. (Optional)',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('items.related', 'brand') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            if("{{ $selectedBrand = App\Models\Brand::find(isset($item) && $item->brand_id ? $item->brand_id : request()->brandId) }}") {
                let $selected = $("<option selected='selected'></option>")
                .val("{{ object_get($selectedBrand, 'id', null) }}")
                .text("{{ object_get($selectedBrand, 'name', null) }}");
                $("#brand").append($selected).trigger('change');
            }
        }
        
        function renderCategoriesSelect(supplierId = null)
        {
            $('#category').select2({
                placeholder: 'Select a category. (Optional)',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('items.related', 'category') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });
            
            if("{{ $selectedCategory = App\Models\Category::find(isset($item) ? $item->category_id : request()->categoryId) }}") {
                let $selected = $("<option selected='selected'></option>")
                    .val("{{ object_get($selectedCategory, 'id', null) }}")
                    .text("{{ object_get($selectedCategory, 'name', null) }}");
                $("#category").append($selected).trigger('change');
            }
        }

        function renderSectionsSelect()
        {
            $('#section').select2({
                placeholder: 'Select a section. (Optional)',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('items.related', 'section') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            if("{{ $selectedSection = App\Models\Section::find(isset($item) ? $item->section_id : request()->sectionId) }}") {
                let $selected = $("<option selected='selected'></option>")
                    .val("{{ object_get($selectedSection, 'id', request()->sectionId) }}")
                    .text("{{ object_get($selectedSection, 'name', request()->sectionId) }}");
                $("#section").append($selected).trigger('change');
            }
        }

        function renderItemTypesSelect()
        {
            $('#item_type').select2({
                placeholder: 'Select an item type.',
                width: 'resolve',
                allowClear: true,
                dropdownAutoWidth: true,
            });
        }

        function checkIsPromoItem()
        {       
            if($('#is_promo').prop('checked')) {
                $('#is-available-form').hide();
                $('#reorder-point-form').hide();
            }
            
            $('#is_promo').click(function() {
                $('#is-available-form').show();
                $('#reorder-point-form').show();
                if($(this).prop("checked") == true) {
                    $('#is-available-form').hide();
                    $('#reorder-point-form').hide();
                    $('#is-available').prop('checked', false);
                }
            });
        }
    </script>
    <script>
        let validPrice = new RegExp(/^\d*\.?\d*$/);
        let lastValidPriceValue = $('#price').val();

        function validatePrice(element) {
            if(validPrice.test(element.value)) {
                lastValidPriceValue = element.value;
            } else {
                element.value = lastValidPriceValue;
            }

            let price = $('#price').val();
            let priceWithTax = price * "{{ getBaseValueWithTax() }}";
            $('#price-with-tax').text('Price with tax: ₱' + priceWithTax.toFixed(2));
        }
    </script>
@endpush