{{-- Name --}}
<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>
    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name"
            value="{{ old('name', $item->name ?? null) }}" placeholder="Name" required>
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
            name="box_code" value="{{ old('box_code', $item->box_code ?? null) }}" placeholder="Box Code (Optional)">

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


{{-- Item Type --}}
<div class="form-group row">
    <label for="item_type" class="col-md-4 col-form-label text-md-right">Item Type:</label>

    <div class="col-md-6">
        <select name="item_type" class="form-control @error('item_type') is-invalid @enderror" id="item_type">
            <option value=""></option>
            @foreach ($itemTypes as $itemType)
                <option value="{{ $itemType }}"
                    {{ old('item_type', $item->item_type ?? null) == $itemType ? 'selected' : null }}>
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
                    <option value="{{ $costingMethod }}" @if (old('costing_method', $item->costing_method ?? null) == $costingMethod) selected @endif>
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
        <select name="unit_of_measurement" class="form-control @error('unit_of_measurement') is-invalid @enderror"
            id="unit_of_measurement">
            <option val=""></option>
            @foreach ($unitOfMeasurements as $unitOfMeasurement)
                <option value="{{ $unitOfMeasurement }}" @if (old('unit_of_measurement', $item->unit_of_measurement ?? null) == $unitOfMeasurement) selected @endif>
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

{{-- Unit Of Measurement quantity --}}
<div class="form-group row">
    <label for="uom_quantity" class="col-md-4 col-form-label text-md-right">Unit Of Measurement quantity:</label>
    <div class="col-md-6">
        <input id="uom_quantity" type="number" class="form-control @error('uom_quantity') is-invalid @enderror"
            name="uom_quantity" value="{{ old('uom_quantity', $item->uom_quantity ?? null) }}"
            placeholder="uom_quantity" required>
        @error('uom_quantity')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Unit Of Measurement quantity --}}

{{-- Width --}}
<div class="form-group row">
    <label for="width" class="col-md-4 col-form-label text-md-right">Width:</label>
    <div class="col-md-6">
        <input id="width" type="number" class="form-control @error('width') is-invalid @enderror"
            name="width" value="{{ old('width', $item->width ?? null) }}" placeholder="Width">
        @error('width')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Width --}}

{{-- Height --}}
<div class="form-group row">
    <label for="height" class="col-md-4 col-form-label text-md-right">Height:</label>
    <div class="col-md-6">
        <input id="height" type="number" class="form-control @error('height') is-invalid @enderror"
            name="height" value="{{ old('height', $item->height ?? null) }}" placeholder="Height">
        @error('height')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Height --}}

{{-- Length --}}
<div class="form-group row">
    <label for="length" class="col-md-4 col-form-label text-md-right">Length:</label>
    <div class="col-md-6">
        <input id="length" type="number" class="form-control @error('length') is-invalid @enderror"
            name="length" value="{{ old('length', $item->length ?? null) }}" placeholder="Length">
        @error('length')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Length --}}

{{-- Weight --}}
<div class="form-group row">
    <label for="weight" class="col-md-4 col-form-label text-md-right">Weight:</label>
    <div class="col-md-6">
        <input id="weight" type="number" class="form-control @error('weight') is-invalid @enderror"
            name="weight" value="{{ old('weight', $item->weight ?? null) }}" placeholder="Weight">
        @error('weight')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Weight --}}

@if (config('modules.accounting'))
    {{-- Income --}}
    <div class="form-group row">
        <label for="income_coa_id" class="col-md-4 col-form-label text-md-right">Income COA:</label>

        <div class="col-md-6 d-inline">
            <div wire:ignore>
                <select wire:model="income_coa_id" id="income-coa" name="income_coa_id"
                    value="{{ old('income_coa_id', $item->income_coa_id ?? null) }}"></select>
            </div>

            @error('income_coa_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    {{-- Income --}}

    {{-- Inventory --}}
    <div class="form-group row">
        <label for="inventory_coa_id" class="col-md-4 col-form-label text-md-right">Inventory COA:</label>

        <div class="col-md-6 d-inline">
            <div wire:ignore>
                <select wire:model="inventory_coa_id" id="inventory-coa" name="inventory_coa_id"
                    value="{{ old('inventory_coa_id', $item->inventory_coa_id ?? null) }}"></select>
            </div>

            @error('inventory_coa_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    {{-- Inventory --}}

    {{-- Expense --}}
    <div class="form-group row">
        <label for="expense_coa_id" class="col-md-4 col-form-label text-md-right">Expense COA:</label>

        <div class="col-md-6 d-inline">
            <div wire:ignore>
                <select wire:model="expense_coa_id" id="expense-coa" name="expense_coa_id"
                    value="{{ old('expense_coa_id', $item->expense_coa_id ?? null) }}"></select>
            </div>

            @error('expense_coa_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    {{-- Expense --}}
@endif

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

    <a href="{{ route('categories.index') }}" class="btn-sm btn-light" target="_blank">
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

    <a href="{{ route('sections.index') }}" class="btn-sm btn-light" target="_blank">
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

    <a href="{{ route('brands.index') }}" class="btn-sm btn-light" target="_blank">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Brand --}}

{{-- Months before expiration --}}
<div class="form-group row">
    <label for="duration_before_expiration" class="col-md-4 col-form-label text-md-right">Months before
        expiration:</label>

    <div class="col-md-6">
        <input id="duration_before_expiration" type="text"
            class="form-control @error('duration_before_expiration') is-invalid @enderror"
            name="duration_before_expiration"
            value="{{ old('duration_before_expiration', $item->duration_before_expiration ?? null) }}"
            placeholder="Month/s to notify before expiration (Optional)">

        @error('duration_before_expiration')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Months before expiration --}}

<div class="supplier-wrapper" style="display: none">
    {{-- Price --}}
    <div class="form-group row">
        <label for="supplier_price" class="col-md-4 col-form-label text-md-right">Supplier Price:</label>

        <div class="col-md-6">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">₱</span>
                </div>
                <input id="supplier_price" type="text"
                    class="form-control @error('supplier_price') is-invalid @enderror" name="supplier_price"
                    placeholder="Supplier Price.">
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

{{-- Is Available --}}
<div id="is-available-form" class="form-group row">
    <label for="is_available" class="col-md-4 col-form-label text-md-right">Is Available:</label>
    <div class="col-md-6">
        <div class="form-check form-control border-0">
            <input type="hidden" name="is_available" value="0">
            <input name="is_available" id="is_available" value="1" type="checkbox" class="form-check-input"
                @if (old('is_available', $item->is_available ?? true)) checked @endif>
        </div>
    </div>
</div>
{{-- Is Available --}}

{{-- Reward Points --}}
<div class="form-group row">
    <label for="reward_points" class="col-md-4 col-form-label text-md-right">
        Reward Points:
    </label>
    <div class="col-md-6">
        <input id="reward_points" type="text"
            class="form-control text-right @error('reward_points') is-invalid @enderror" name="reward_points"
            value="{{ old('reward_points', $item->reward_points ?? null) }}" placeholder="Reward Points">
        @error('reward_points')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Reward Points --}}

{{-- Is Rewardable --}}
<div id="is-rewardable-form" class="form-group row">
    <label for="is_rewardable" class="col-md-4 col-form-label text-md-right">Is Rewardable:</label>
    <div class="col-md-6">
        <div class="form-check form-control border-0">
            <input type="hidden" name="is_rewardable" value="0">
            <input name="is_rewardable" id="is_rewardable" value="1" type="checkbox" class="form-check-input"
                @if (old('is_rewardable', $item->is_rewardable ?? true)) checked @endif>
        </div>
    </div>
</div>
{{-- Is Rewardable --}}

@push('scripts')
    <script>
        $(document).ready(function() {
            renderUnitOfMeasurementsSelect();
            renderCostingMethodsSelect();
            renderBrandsSelect();
            renderCategoriesSelect();
            renderSectionsSelect();
            renderItemTypesSelect();
            renderIncomeCoaSelect();
            renderInventoryCoaSelect();
            renderExpenseCoaSelect();
        });

        function renderUnitOfMeasurementsSelect() {
            $('#unit_of_measurement').select2({
                'val': null,
                placeholder: 'Select a unit of measurement. (Optional)',
                width: '100%',
            });
        }

        function renderCostingMethodsSelect() {
            $('#costing_method').select2({
                'val': null,
                placeholder: 'Select a costing method.',
                width: '100%',
            });
        }

        function renderBrandsSelect() {
            $('#brand').select2({
                placeholder: 'Select a brand. (Optional)',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('items.related', 'brand') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            if (
                "{{ $selectedBrand = App\Models\Brand::find(isset($item) && $item->brand_id ? $item->brand_id : request()->brandId) }}"
            ) {
                let $selected = $("<option selected='selected'></option>")
                    .val("{{ object_get($selectedBrand, 'id', null) }}")
                    .text("{{ object_get($selectedBrand, 'name', null) }}");
                $("#brand").append($selected).trigger('change');
            }
        }

        function renderCategoriesSelect(supplierId = null) {
            $('#category').select2({
                placeholder: 'Select a category. (Optional)',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('items.related', 'category') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            if (
                "{{ $selectedCategory = App\Models\Category::find(isset($item) ? $item->category_id : request()->categoryId) }}"
            ) {
                let $selected = $("<option selected='selected'></option>")
                    .val("{{ object_get($selectedCategory, 'id', null) }}")
                    .text("{{ object_get($selectedCategory, 'name', null) }}");
                $("#category").append($selected).trigger('change');
            }
        }

        function renderSectionsSelect() {
            $('#section').select2({
                placeholder: 'Select a section. (Optional)',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('items.related', 'section') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            if (
                "{{ $selectedSection = App\Models\Section::find(isset($item) ? $item->section_id : request()->sectionId) }}"
            ) {
                let $selected = $("<option selected='selected'></option>")
                    .val("{{ object_get($selectedSection, 'id', request()->sectionId) }}")
                    .text("{{ object_get($selectedSection, 'name', request()->sectionId) }}");
                $("#section").append($selected).trigger('change');
            }
        }

        function renderIncomeCoaSelect() {
            $('#income-coa').select2({
                placeholder: 'Select an account. (Optional)',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('items.incomeChartOfAccounts') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            if (
                "{{ $selectedIncomeCoa = App\Models\ChartOfAccount::find(isset($item) && $item->income_coa_id ? $item->income_coa_id : request()->income_coa_id) }}"
            ) {
                let $selected = $("<option selected='selected'></option>")
                    .val("{{ object_get($selectedIncomeCoa, 'id', null) }}")
                    .text(
                        "{{ object_get($selectedIncomeCoa, 'code', null) }} {{ object_get($selectedIncomeCoa, 'name', null) }}"
                    );
                $("#income-coa").append($selected).trigger('change');
            }
        }

        function renderInventoryCoaSelect() {
            $('#inventory-coa').select2({
                placeholder: 'Select an account. (Optional)',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('items.inventoryChartOfAccounts') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            if (
                "{{ $selectedInventoryCoa = App\Models\ChartOfAccount::find(isset($item) && $item->inventory_coa_id ? $item->inventory_coa_id : request()->inventory_coa_id) }}"
            ) {
                let $selected = $("<option selected='selected'></option>")
                    .val("{{ object_get($selectedInventoryCoa, 'id', null) }}")
                    .text(
                        "{{ object_get($selectedInventoryCoa, 'code', null) }} {{ object_get($selectedInventoryCoa, 'name', null) }}"
                    );
                $("#inventory-coa").append($selected).trigger('change');
            }
        }

        function renderExpenseCoaSelect() {
            $('#expense-coa').select2({
                placeholder: 'Select an account. (Optional)',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('items.expenseChartOfAccounts') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            if (
                "{{ $selectedExpenseCoa = App\Models\ChartOfAccount::find(isset($item) && $item->expense_coa_id ? $item->expense_coa_id : request()->expense_coa_id) }}"
            ) {
                let $selected = $("<option selected='selected'></option>")
                    .val("{{ object_get($selectedExpenseCoa, 'id', null) }}")
                    .text(
                        "{{ object_get($selectedExpenseCoa, 'code', null) }} {{ object_get($selectedExpenseCoa, 'name', null) }}"
                    );
                $("#expense-coa").append($selected).trigger('change');
            }
        }

        function renderItemTypesSelect() {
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
            if (validPrice.test(element.value)) {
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
