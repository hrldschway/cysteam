{{-- Name --}}
<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>
    <div class="col-md-6">
        {{-- @if(request()->route()->getName() == 'items.create') --}}
            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $item->name ?? null) }}" placeholder="Name" required autofocus>

            @error('name')
                <span class="invalid-feedback mr-2" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        {{-- @else
            <div class="input-group">
                <div class="input-group-text form-control">{{ $item->name }}</div>
                <input type="hidden" name="name" value="{{ $item->name }}">
            </div>
        @endif --}}
    </div>
</div>
{{-- Name --}}

{{-- Item Code --}}
<div class="form-group row">
    <label for="item_code" class="col-md-4 col-form-label text-md-right">Item Code:</label>

    <div class="col-md-6">
        <input id="item_code" type="text" class="form-control @error('item_code') is-invalid @enderror" name="item_code" value="{{ old('item_code', $item->item_code ?? null) }}" placeholder="Item Code" autofocus>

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
        <input id="box_code" type="text" class="form-control @error('box_code') is-invalid @enderror" name="box_code" value="{{ old('box_code', $item->box_code ?? null) }}" placeholder="Box Code" autofocus>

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
        <input id="package_code" type="text" class="form-control @error('package_code') is-invalid @enderror" name="package_code" value="{{ old('package_code', $item->package_code ?? null) }}" placeholder="Package Code" autofocus>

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
                name="price" value="{{ old('price', $item->price ?? null) }}" placeholder="Item Price" 
                oninput="validatePrice(this);" required>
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
        <small class="form-text text-muted d-block font-italic">A reorder point is the unit quantity that triggers the purchase of a particular stock item.</small>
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

{{-- Category --}}
<div class="form-group row">
    <label for="category_id" class="col-md-4 col-form-label text-md-right">Category:</label>

    <div class="col-md-6 d-inline">
        <div wire:ignore>
            <select wire:model="category_id" id="category"></select>
        </div>

        @error('category_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('categories.create', ['from' => url()->current(), 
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
        <div wire:ignore>
            <select wire:model="section_id" id="section"></select>
        </div>

        @error('section_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('sections.create', ['from' => url()->current(), 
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
            <select wire:model="category_id" id="brand"></select>
        </div>

        @error('brand_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('brands.create', ['from' => url()->current(), 
        'sectionId' => isset($item) && $item->section_id ? $item->section_id : request()->sectionId, 
        'categoryId' => isset($item) && $item->category_id ? $item->category_id : request()->categoryId]) }}" class="btn-sm btn-light">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Brand --}}

{{-- Item Type --}}
<div class="form-group row">
    <label for="item_type" class="col-md-4 col-form-label text-md-right">Item Type:</label>

    <div class="col-md-6">
        <select name="item_type" class="form-control @error('item_type') is-invalid @enderror" id="item_type">
            <option value=""></option>
            @foreach ($itemTypes as $itemType)
                <option value="{{ $itemType }}" {{ (isset($item) && $item->item_type == $itemType ? 'selected' : null) }}>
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

{{-- Months before expiration --}}
<div class="form-group row">
    <label for="duration_before_expiration" class="col-md-4 col-form-label text-md-right">Months before expiration:</label>

    <div class="col-md-6">
        <input id="duration_before_expiration" type="text" class="form-control @error('duration_before_expiration') is-invalid @enderror" name="duration_before_expiration" value="{{ old('duration_before_expiration', $item->duration_before_expiration ?? null) }}" placeholder="Month/s to notify before expiration">

        @error('duration_before_expiration')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Months before expiration --}}

{{-- Is Promo --}}
<div class="form-group row">
    <label for="is_promo" class="col-md-4 col-form-label text-md-right">Is Promo Item:</label>
    <div class="col-md-6">
        <div class="form-check form-control border-0">
            <input type="hidden" name="is_promo" value="0">
            <input name="is_promo" id="is_promo" value="{{ old('is_promo', isset($item) ? $item->is_promo : true) }}" 
                class="form-check-input" type="checkbox">
        </div>
    </div>
</div>
{{-- Is Promo --}}

<div id="isPromoDetails">
    {{-- Related Items --}}
    <div class="form-group row">
        <label for="items" class="col-md-4 col-form-label text-md-right">Items:</label>

        <div class="col-md-6 d-inline">
            <div wire:ignore>
                <select name="items[]" id="related-items" multiple="multiple"></select>
            </div>

            @error('items')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    {{-- Related Items --}}

    {{-- Description --}}
    <div class="form-group row">
        <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

        <div class="col-md-6 d-inline">
            <textarea name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', isset($item) ? $item->description : null) }}</textarea>

            @error('description')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    {{-- Description --}}
    
    {{-- Is Available --}}
    <div class="form-group row">
        <label for="is_available" class="col-md-4 col-form-label text-md-right">Is Available:</label>
        <div class="col-md-6">
            <div class="form-check form-control border-0">
                <input type="hidden" name="is_available" value="0">
                <input name="is_available" id="is_available" 
                    value="{{ old('is_available', isset($item) ? $item->is_available : true) }}" 
                    class="form-check-input" type="checkbox">
            </div>
        </div>
    </div>
    {{-- Is Available --}}
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderUnitOfMeasurementsSelect();
            renderCostingMethodsSelect();
            renderBrandsSelect();
            renderCategoriesSelect();
            renderSectionsSelect();
            renderItemTypesSelect();
            
            $("#isPromoDetails").hide();
            if($('#is_promo').prop('checked')) {
                $('#isPromoDetails').show();
                    renderRelatedItemsSelect();
            }
            $('#is_promo').click(function() {
                $('#isPromoDetails').hide();
                if($(this).prop("checked") == true) {
                    $('#isPromoDetails').show();
                    renderRelatedItemsSelect();
                }
            });

            $('#category').on('change', function (e) {
                @this.set('category_id', e.target.value);
            });
            
            $('#brand').on('change', function (e) {
                @this.set('brand_id', e.target.value);
            });
                        
            $('#section').on('change', function (e) {
                @this.set('section_id', e.target.value);
            });
        });

        function renderUnitOfMeasurementsSelect()
        {
            $('#unit_of_measurement').select2({
                'val': null,
                placeholder: 'Select a unit of measurement.',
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

        function renderBrandsSelect()
        {
            $('#brand').select2({
                placeholder: 'Select a brand.',
                width: "100%",
                allowClear: true,
                minimumInputLength: 3,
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
            
            if("{{ App\Models\Brand::find($brand_id) }}") {
                let $selected = $("<option selected='selected'></option>")
                .val("{{ $brand_id }}")
                .text("{{ object_get(App\Models\Brand::find($brand_id), 'name', '') }}");
                $("#brand").append($selected).trigger('change');
            }
        }
        
        function renderCategoriesSelect(supplierId = null)
        {
            $('#category').select2({
                placeholder: 'Select a category.',
                width: "100%",
                allowClear: true,
                minimumInputLength: 3,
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
            
            if("{{ App\Models\Category::find($category_id) }}") {
                let $selected = $("<option selected='selected'></option>")
                    .val("{{ $category_id }}")
                    .text("{{ object_get(App\Models\Category::find($category_id), 'name', null) }}");
                $("#category").append($selected).trigger('change');
            }
        }

        function renderSectionsSelect()
        {
            $('#section').select2({
                placeholder: 'Select a section.',
                width: "100%",
                allowClear: true,
                minimumInputLength: 3,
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

            if("{{ App\Models\Section::find($section_id) }}") {
                let $selected = $("<option selected='selected'></option>")
                    .val("{{ $section_id }}")
                    .text("{{ object_get(App\Models\Section::find($section_id), 'name', null) }}");
                $("#section").append($selected).trigger('change');
            }
        }

        function renderRelatedItemsSelect()
        {
            $('#related-items').select2({
                placeholder: 'Select an item.',
                width: "100%",
                minimumInputLength: 3,
                multiple: true,
                ajax: {
                    url: "{{ route('items.related', 'item') }}",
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