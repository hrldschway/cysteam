<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($item->id)
                    Update
                @else
                    Create
                @endif 
                Item
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="col-md-12 d-flex px-0">
            <!-- COL 1 -->
            <div class="col-md-3 pl-0 pr-3">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Name:
                    </label>
        
                    <input wire:model.lazy="item.name" type="text" placeholder="Enter name"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    
                    @error('item.name')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Item Code:
                    </label>
        
                    <input wire:model.lazy="item.item_code" type="text" placeholder="Enter item code (OPTIONAL)"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    
                    @error('item.item_code')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Box Code:
                    </label>
        
                    <input wire:model.lazy="item.box_code" type="text" placeholder="Enter box code (OPTIONAL)"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    
                    @error('item.box_code')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Package Code:
                    </label>
        
                    <input wire:model.lazy="item.package_code" type="text" placeholder="Enter package code (OPTIONAL)"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    
                    @error('item.package_code')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Price:
                    </label>
        
                    <div class="input-group">
                        <input wire:ignore wire:model="item.price" id="price" type="text"
                            class="form-control @error('item.price') is-invalid @enderror" 
                            name="price" placeholder="Item Price" oninput="validatePrice(this);" required>

                        <div class="input-group-append">
                            <span class="input-group-text" data-toggle="tooltip" title="Input Price without Tax">
                                <i class="fa fa-question-circle text-primary"></i>
                            </span>
                        </div>
                    </div>
                    <small id="price-with-tax" class="form-text text-muted d-block">
                        Price with tax: ₱ 
                        @isset($item)
                            {{ $item->price_with_tax }}
                        @endisset
                    </small>

                    @error('item.price')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Item Type:
                    </label>
        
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
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Costing Method:
                    </label>
        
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
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
            </div>

            
            <!-- COL 2 -->
            <div class="col-md-3 px-1">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Reorder Point:
                    </label>
        
                    <input wire:model="item.reorder_point" id="reorder_point" type="text"
                        class="form-control @error('item.reorder_point') is-invalid @enderror" 
                        name="reorder_point" placeholder="Reorder Point (Optional)">

                    <small class="form-text text-muted d-block font-italic">
                        A reorder point is the unit quantity that triggers the purchase of a particular stock item.
                    </small>
                    
                    @error('item.reorder_point')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Unit Of Measurement:
                    </label>
        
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
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Category:
                    </label>
        
                    <div wire:ignore>
                        <select wire:model="item.category_id" id="category-select" class="form-control">
                        </select>
                    </div>

                    @error('item.category_id')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Section:
                    </label>
        
                    <div wire:ignore>
                        <select wire:model="item.section_id" id="section-select">
                        </select>
                    </div>

                    @error('item.section_id')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Brand:
                    </label>
        
                    <div wire:ignore>
                        <select wire:model="item.brand_id" id="brand-select">
                        </select>
                    </div>

                    @error('item.brand_id')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Months before expiration:
                    </label>
        
                    <input wire:model="item.duration_before_expiration" id="duration_before_expiration" type="text"
                        class="form-control @error('item.duration_before_expiration') is-invalid @enderror" 
                        name="duration_before_expiration" placeholder="Month/s to notify before expiration (Optional)">

                    @error('item.duration_before_expiration')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                <div class="d-flex mb-8">
                    <label class="checkbox checkbox-square">
                        <input wire:model="item.is_available" type="checkbox" name="Checkboxes13_1">
                        <span class="mr-2"></span>Check if the item is available</label>
                </div>
            </div>


            <!-- Col 3 -->
            <div class="col-md-6 d-flex pl-3 pr-0">
                <div class="col-md-12 px-0 d-flex flex-wrap">
                    @if(env('ACCOUNTING'))
                        <div class="col-md-6 d-flex flex-col pl-0 pr-2">
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-1">
                                    Income COA:
                                </label>
                    
                                <div wire:ignore>
                                    <select wire:model="item.income_coa_id" id="income-coa" name="income_coa_id"></select>
                                </div>
        
                                @error('item.income_coa_id')
                                    <span class="text-red-500">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                            @if($item->item_type == App\Enums\ItemType::GOODS)
                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-1">
                                        Inventory COA:
                                    </label>
                        
                                    <div wire:ignore>
                                        <select wire:model="item.inventory_coa_id" id="inventory-coa" name="inventory_coa_id"></select>
                                    </div>
            
                                    @error('item.inventory_coa_id')
                                        <span class="text-red-500">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            @endif
                        </div>
                    
                        <div class="col-md-6 pl-2 pr-0">
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-1">
                                    Expense COA:
                                </label>
                    
                                <div wire:ignore>
                                    <select wire:model="item.expense_coa_id" id="expense-coa" name="expense_coa_id"></select>
                                </div>
        
                                @error('item.expense_coa_id')
                                    <span class="text-red-500">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>
                    @endif
                    
                    @if ($item->item_type == 'Goods')
                        <div class="col-md-12 px-0">
                            <div class="border-1 border-muted rounded p-5">
                                <div class="supplier-wrapper">
                                    <div class="mb-4">
                                        <span class="text-xl font-weight-bold">
                                            Supplier/s
                                        </span>
                                    </div>
                                    <div class="mb-2">
                                        <label class="block text-gray-700 text-sm font-bold mb-1">
                                            Supplier:
                                        </label>
                            
                                        <div wire:ignore>
                                            <select wire:model="supplierId" id="supplier_id" name="supplier_id"></select>
                                        </div>
                        
                                        @error('supplierId')
                                            <span class="text-red-500">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
    
                                    <div class="mb-2">
                                        <label class="block text-gray-700 text-sm font-bold mb-1">
                                            Supplier Price:
                                        </label>
                            
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">₱</span>
                                            </div>
                        
                                            <input wire:model.lazy="supplierPrice" id="supplier_price" type="text" name="supplier_price"
                                                class="form-control @error('supplierPrice') is-invalid @enderror" placeholder="Supplier Price.">
                                        </div>
                        
                                        @error('supplierPrice')
                                            <span class="text-red-500">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
    
                                    <div class="mb-3">
                                        <label class="block text-gray-700 text-sm font-bold mb-1">
                                            Supplier Remarks:
                                        </label>
    
                                        <input wire:model.lazy="supplierRemarks" type="text" placeholder="Enter supplier remarks (OPTIONAL)"
                                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                                        
                                        @error('supplierRemarks')
                                            <span class="text-red-500">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="p-3 border-1 border-warning rounded d-flex align-items-center mb-2">
                                        <i class="la la-warning text-warning mr-2"></i>
                                        <span class="text-warning line-height-md text-sm">
                                            Attach a supplier by clicking 'Add' after filling out the fields before creating an item (optional).
                                        </span>
                                    </div>
    
                                    <div class="w-100 d-flex justify-content-end">
                                        <button wire:click.prevent="attachSupplier" class="btn btn-sm btn-primary" wire:loading.attr="disabled" wire:target="attachSupplier">
                                            <div class="d-flex align-items-center">
                                                <span wire:loading wire:target="attachSupplier" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                                                <span wire:loading wire:target="attachSupplier">Adding...</span>
                                            </div>
                                            <span wire:loading.remove wire:target="attachSupplier">Add</span>
                                        </button>
                                    </div>
    
                                    @if ($supplierInputs)
                                        <div class="border-t border-muted mt-3"></div>
                                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" style="margin-bottom: 0 !important">
                                            <thead>
                                                <tr>
                                                    <th>Supplier</th>
                                                    <th>Price</th>
                                                    <th>Remarks</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                        
                                            <tbody>
                                                @foreach($supplierInputs as $key => $supplierInput)
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="ml-3">
                                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                        @php
                                                                            $supplier = App\Models\Supplier::find($supplierInput['supplierId']);
                                                                        @endphp
                        
                                                                        {{ $supplier->name }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="ml-3">
                                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                        @money($supplierInput['supplierPrice'] ?? 0 , 'PHP')
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </td>
                        
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="ml-3">
                                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                        {{ $supplierInput['supplierRemarks'] }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </td>
                        
                                                        <td class="text-right">
                                                            <div class="d-inline-flex">
                                                                <button wire:click="detachSupplier({{ $key }})" class="btn btn-sm btn-clean btn-icon" type="button">
                                                                    <i class="la la-trash"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                </div>
                            </div>  
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="bg-white-50 flex justify-end mt-4">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="create">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="create" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="create">Creating...</span>
                    </div>
                    <span wire:loading.remove wire:target="create">Create</span>
                </button>
            </span>
        </div>
    </div>
</div>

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

    function renderCategoriesSelect() {
        $('#category-select').select2({
            placeholder: 'Select a category (OPTIONAL)',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('items.related', 'category') }}",
                data: function (params) {
                    var query = {
                        search: params.term,
                        page: params.page || 1,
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

        $('#category-select').on('change', function(e) {
            @this.set('item.category_id', e.target.value);
        });

        if(@this.item.category_id) {
            var $newOption = $("<option selected='selected'></option>")
                .val(@this.item.category_id)
                .text(@this.supplierName);
            $("#category-select").append($newOption).trigger('change');
        }
    }

    function renderSectionsSelect()
    {
        $('#section-select').select2({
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

        $('#section-select').on('change', function(e) {
            @this.set('item.section_id', e.target.value);
        });
    }

    function renderBrandsSelect()
    {
        $('#brand-select').select2({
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

        $('#brand-select').on('change', function(e) {
            @this.set('item.brand_id', e.target.value);
        });
    }

    function renderSuppliersSelect()
    {
        console.log('supplierIds: ', @this.supplierIds);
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
                    return {
                        results: data.results,
                        pagination: {
                            more: data.hasMorePages,
                        },
                    };
                }
            },
        });

        $('#supplier_id').on('change', function(e) {
            @this.set('supplierId', e.target.value);
        });
    }

    window.addEventListener('render-suppliers-inputs', event => {
        $('.supplier-wrapper').show();
        renderSuppliersSelect();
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