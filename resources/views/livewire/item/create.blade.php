<div>
    <form wire:submit.prevent="save">
        @csrf
        <div class="row mb-3">
            <div class="col-12 d-flex flex-row-reverse">
                <button type="submit" class="btn btn-primary">
                    <i class="icon-xl la la-send" text-success mr-5></i>Save
                </button>
            </div>
        </div>

        <div class="row">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">
                        <h3>Create Item</h3>
                    </div>

                    <div class="card-body">
                        {{-- Name --}}
                        <div class="form-group row">
                            <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

                            <div class="col-md-6">
                                <input wire:model="item.name" id="item_name" type="text" 
                                    class="form-control @error('item.name') is-invalid @enderror" 
                                    name="item_name" placeholder="Name" required>

                                @error('item.name')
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
                                <input wire:model="item.item_code" id="item_code" type="text" name="item_code"
                                    class="form-control @error('item.item_code') is-invalid @enderror" placeholder="Item Code (Optional)">

                                @error('item.item_code')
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
                                <input wire:model="item.box_code" id="box_code" type="text"
                                    class="form-control @error('item.box_code') is-invalid @enderror" 
                                    name="box_code" placeholder="Box Code (Optional)">

                                @error('item.box_code')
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
                                <input wire:model="item.package_code" id="package_code" type="text" 
                                    class="form-control @error('item.package_code') is-invalid @enderror" 
                                    name="package_code" placeholder="Package Code (Optional)">

                                @error('item.package_code')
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
                                    <input wire:ignore wire:model="item.price" id="price" type="text"
                                        class="form-control @error('item.price') is-invalid @enderror" 
                                        name="price" placeholder="Item Price" oninput="validatePrice(this);" required>

                                    <div class="input-group-append">
                                        <span class="input-group-text" data-toggle="tooltip" title="Input Price without Tax">
                                            <i class="fa fa-question-circle text-primary"></i>
                                        </span>
                                    </div>

                                    @error('item.price')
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
                                <div wire:ignore>
                                    <select wire:model="item.item_type" name="item_type" id="item_type" class="form-control">

                                        <option value=""></option>
                                        @foreach ($itemTypes as $itemType)
                                            <option value="{{ $itemType }}">
                                                {{ ucwords($itemType) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @error('item.item_type')
                                    <span class="text-danger ml-4" role="alert">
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
                                    <select wire:model="item.costing_method" name="costing_method" id="costing_method"
                                        class="form-control @error('item.costing_method') is-invalid @enderror">

                                        @foreach ($costingMethods as $costingMethod)
                                            <option value="{{ $costingMethod }}">
                                                {{ ucwords($costingMethod) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @error('item.costing_method')
                                    <span class="text-danger ml-4" role="alert">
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
                                <input wire:model="item.reorder_point" id="reorder_point" type="text"
                                    class="form-control @error('item.reorder_point') is-invalid @enderror" 
                                    name="reorder_point" placeholder="Reorder Point (Optional)">

                                <small class="form-text text-muted d-block font-italic">
                                    A reorder point is the unit quantity that triggers the purchase of a particular stock item.
                                </small>
                                
                                @error('item.reorder_point')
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
                                <div wire:ignore>
                                    <select wire:model="item.unit_of_measurement" name="unit_of_measurement"
                                        class="form-control @error('item.unit_of_measurement') is-invalid @enderror" id="unit_of_measurement">

                                        <option val=""></option>
                                        @foreach ($unitOfMeasurements as $unitOfMeasurement)
                                            <option value="{{ $unitOfMeasurement }}">
                                                {{ str_replace('_', ' ', App\Enums\UnitOfMeasurement::getKey($unitOfMeasurement)) }} 
                                                - ({{ ucwords($unitOfMeasurement) }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @error('item.unit_of_measurement')
                                    <span class="text-danger ml-4" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Unit Of Measurement --}}
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                @if(env('ACCOUNTING'))
                    <div class="card card-stretch gutter-b">
                        <div class="card-body">
                            {{-- Income --}}
                            <div class="form-group row">
                                <label for="income_coa_id" class="col-md-4 col-form-label text-md-right">Income COA:</label>

                                <div class="col-md-6 d-inline">
                                    <div wire:ignore>
                                        <select wire:model="item.income_coa_id" id="income-coa" name="income_coa_id"></select>
                                    </div>

                                    @error('item.income_coa_id')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- Income --}}

                            {{-- Inventory --}}
                            {{-- @if($item->item_type == App\Enums\ItemType::GOODS) --}}
                                <div class="form-group row">
                                    <label for="inventory_coa_id" class="col-md-4 col-form-label text-md-right">Inventory COA:</label>

                                    <div class="col-md-6 d-inline">
                                        <div wire:ignore>
                                            <select wire:model="item.inventory_coa_id" id="inventory-coa" name="inventory_coa_id"></select>
                                        </div>

                                        @error('item.inventory_coa_id')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            {{-- @endif --}}
                            {{-- Inventory --}}

                            {{-- Expense --}}
                            <div class="form-group row">
                                <label for="expense_coa_id" class="col-md-4 col-form-label text-md-right">Expense COA:</label>

                                <div class="col-md-6 d-inline">
                                    <div wire:ignore>
                                        <select wire:model="item.expense_coa_id" id="expense-coa" name="expense_coa_id"></select>
                                    </div>

                                    @error('item.expense_coa_id')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- Expense --}}
                        </div>
                    </div>
                @endif

                <div class="card">
                    <div class="card-body">
                        {{-- Category --}}
                        <div class="form-group row">
                            <label for="category_id" class="col-md-4 col-form-label text-md-right">Category:</label>

                            <div class="col-md-6 d-inline">
                                <div wire:ignore>
                                    <select wire:model="item.category_id" id="category" name="category_id"></select>
                                </div>

                                @error('item.category_id')
                                    <span class="text-danger" role="alert">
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
                                <div wire:ignore>
                                    <select wire:model="item.section_id" id="section" name="section_id"></select>
                                </div>

                                @error('item.section_id')
                                    <span class="text-danger" role="alert">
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
                                    <select wire:model="item.brand_id" id="brand" name="brand_id"></select>
                                </div>

                                @error('item.brand_id')
                                    <span class="text-danger" role="alert">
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
                            <label for="duration_before_expiration" class="col-md-4 col-form-label text-md-right">Months before expiration:</label>

                            <div class="col-md-6">
                                <input wire:model="item.duration_before_expiration" id="duration_before_expiration" type="text"
                                    class="form-control @error('item.duration_before_expiration') is-invalid @enderror" 
                                    name="duration_before_expiration" placeholder="Month/s to notify before expiration (Optional)">

                                @error('item.duration_before_expiration')
                                    <span class="invalid-feedback mr-2" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Months before expiration --}}

                        {{-- Is Available --}}
                        <div id="is-available-form" class="form-group row">
                            <label for="is_available" class="col-md-4 col-form-label text-md-right">Is Available:</label>
                            <div class="col-md-6">
                                <div class="form-check form-control border-0">
                                    <input wire:model="item.is_available" name="is_available" id="is_available" value="1" type="checkbox" class="form-check-input">
                                </div>
                            </div>
                        </div>
                        {{-- Is Available --}}
                    </div>
                </div>
                
                @if ($item->item_type == 'Goods')
                    <div class="supplier-wrapper mt-3">
                        @include('item.suppliers')
                    </div>
                @endif
            </div>
        </div>
    </form>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderItemTypesSelect();
            renderCostingMethodsSelect();
            renderUnitOfMeasurementsSelect();
            renderIncomeCoaSelect();
            renderInventoryCoaSelect();
            renderExpenseCoaSelect();

            renderCategoriesSelect();
            renderSectionsSelect();
            renderBrandsSelect();
            renderSuppliersSelect();
            
            $('.supplier-wrapper').hide();

            $('#item_type').on('change', function(e) {
                @this.set('item.item_type', e.target.value);
            });

            $('#costing_method').on('change', function(e) {
                @this.set('item.costing_method', e.target.value);
            });

            $('#unit_of_measurement').on('change', function(e) {
                @this.set('item.unit_of_measurement', e.target.value);
            });
            
            $('#category').on('change', function(e) {
                @this.set('item.category_id', e.target.value);
            });

            $('#section').on('change', function(e) {
                @this.set('item.section_id', e.target.value);
            });

            $('#brand').on('change', function(e) {
                @this.set('item.brand_id', e.target.value);
            });
        });

        function renderItemTypesSelect()
        {
            $('#item_type').select2({
                placeholder: 'Select an item type.',
                width: '100%',
                dropdownAutoWidth: true,
            });
        }

        function renderCostingMethodsSelect()
        {
            $('#costing_method').select2({
                placeholder: 'Select a costing method.',
                width: '100%',
            });
        }

        function renderUnitOfMeasurementsSelect()
        {
            $('#unit_of_measurement').select2({
                'val': null,
                placeholder: 'Select a unit of measurement. (Optional)',
                width: '100%',
            });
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
        }

        function renderIncomeCoaSelect()
        {
            $('#income-coa').select2({
                placeholder: 'Select an account',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('items.incomeChartOfAccounts') }}",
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
            
            $('#income-coa').on('change', function(e) {
                @this.set('item.income_coa_id', e.target.value);
            });
        }

        function renderInventoryCoaSelect()
        {
            $('#inventory-coa').select2({
                placeholder: 'Select an account',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('items.inventoryChartOfAccounts') }}",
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
            
            $('#inventory-coa').on('change', function(e) {
                @this.set('item.inventory_coa_id', e.target.value);
            });
        }

        function renderExpenseCoaSelect()
        {
            $('#expense-coa').select2({
                placeholder: 'Select an account',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('items.expenseChartOfAccounts') }}",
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
            
            $('#expense-coa').on('change', function(e) {
                @this.set('item.expense_coa_id', e.target.value);
            });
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
        }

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
        }

        function renderSuppliersSelect()
        {
            $('#supplier_id').select2({
                placeholder: 'Select a supplier. (Optional)',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('items.getSuppliers') }}",
                    data: function (params) {
                        var query = {
                            supplierIds: @this.supplierIds,
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function (data) {
                        console.log(data);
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

        function setSupplier(item) {
            @this.set('supplierId', item.value);
        }

        window.addEventListener('get-suppliers-select', event => {
            $('.supplier-wrapper').show();
            $('#supplier_id').val(null).trigger('change');
            renderSuppliersSelect();

            renderCategoriesSelect();
            renderSectionsSelect();
            renderBrandsSelect();
            renderIncomeCoaSelect();
            renderInventoryCoaSelect();
            renderExpenseCoaSelect();
        });

        window.addEventListener('hide-suppliers-select', event => {
            $('.supplier-wrapper').hide();
        })

        window.addEventListener('reset-supplier-select', event => {
            $('#supplier_id').val(null).trigger('change');
        })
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