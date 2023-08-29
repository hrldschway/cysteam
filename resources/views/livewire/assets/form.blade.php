<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($asset->id)
                    Update
                @else
                    Create
                @endif 
                Asset
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="col-md-12 d-flex px-0">
            <div class="col-md-6 pl-0 pr-2">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Name:
                    </label>
        
                    <input wire:model.lazy="asset.name" type="text" placeholder="Enter name"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    
                    @error('asset.name')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Description:
                    </label>
        
                    <input wire:model.lazy="asset.description" type="text" placeholder="Enter description (OPTIONAL)"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    
                    @error('asset.description')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <div class="mb-3">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Asset Category
                        </label>
                        <div wire:ignore class="flex items-center">
                            <select id="category-select"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            </select>
                        </div>
                        @error('asset.asset_category_id') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <div class="mb-3">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Asset Location
                        </label>
                        <div wire:ignore class="flex items-center">
                            <select id="location-select"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            </select>
                        </div>
                        @error('asset.asset_location_id') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <div class="mb-3">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Assign To
                        </label>
                        <div wire:ignore class="flex items-center">
                            <select id="employee-select"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            </select>
                        </div>
                        @error('asset.assign_to') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-2">Purchase Date</label>
        
                    <div wire:ignore class="input-group date">
                        <input wire:model="asset.purchase_date" id="purchase-datepicker" type="text" class="form-control datepicker field"
                            name="date" readonly placeholder="Select date" />
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-calendar-check-o"></i>
                            </span>
                        </div>
                    </div>
                    @error('asset.purchase_date')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="col-md-6 pr-0 pl-2">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Purchase Price:
                    </label>
        
                    <input wire:model.lazy="asset.purchase_price" type="number" placeholder="Enter price"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    
                    @error('asset.purchase_price')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Tag:
                    </label>
        
                    <input wire:model.lazy="asset.tag" type="text" placeholder="Enter tag (OPTIONAL)"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    
                    @error('asset.tag')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Serial Number:
                    </label>
        
                    <input wire:model.lazy="asset.serial_number" type="text" placeholder="Enter serial number (OPTIONAL)"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    
                    @error('asset.serial_number')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Manufacturer:
                    </label>
        
                    <input wire:model.lazy="asset.manufacturer" type="text" placeholder="Enter manufacturer (OPTIONAL)"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    
                    @error('asset.manufacturer')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Model:
                    </label>
        
                    <input wire:model.lazy="asset.model" type="text" placeholder="Enter model (OPTIONAL)"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    
                    @error('asset.model')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Status
                    </label>
                    <div wire:ignore class="flex items-center">
                        <select wire:model="asset.status" id="status-select"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            <option value=""></option>
                            @foreach ($assetStatuses as $assetStatus)
                                <option value="{{ $assetStatus }}">{{ $assetStatus }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('asset.status') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <div class="bg-white-50 flex justify-end mt-8">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="save" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="save">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="save">Saving...</span>
                    </div>
                    <span wire:loading.remove wire:target="save">Save</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderAssetCategorySelect();
        renderAssetLocationSelect();
        renderEmployeeSelect();
        renderPurchaseDatepicker();
        renderStatusSelect();

        function renderAssetCategorySelect()
        {
            $('#category-select').select2({
                placeholder: 'Select asset category (OPTIONAL)',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('assets.assetCategories') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        console.log('hey: ', params);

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
                @this.set('asset.asset_category_id', e.target.value);
            });

            if(@this.asset.asset_category_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.asset.asset_category_id)
                    .text(@this.categoryName);
                $("#category-select").append($newOption).trigger('change');
            }
        }

        function renderAssetLocationSelect()
        {
            $('#location-select').select2({
                placeholder: 'Select asset location (OPTIONAL)',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('assets.assetLocations') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        console.log('hey: ', params);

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

            $('#location-select').on('change', function(e) {
                @this.set('asset.asset_location_id', e.target.value);
            });

            if(@this.asset.asset_location_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.asset.asset_location_id)
                    .text(@this.locationName);
                $("#location-select").append($newOption).trigger('change');
            }
        }

        function renderEmployeeSelect()
        {
            $('#employee-select').select2({
                placeholder: 'Select employee (OPTIONAL)',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('assets.employees') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        console.log('hey: ', params);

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

            $('#employee-select').on('change', function(e) {
                @this.set('asset.assign_to', e.target.value);
            });

            if(@this.asset.assign_to) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.asset.assign_to)
                    .text(@this.employeeName);
                $("#employee-select").append($newOption).trigger('change');
            }
        }

        function renderPurchaseDatepicker() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "top left",
                    templates: arrows,
                    width: "150px"
                });
            });

            $('#purchase-datepicker').on('change', function(e) {
                @this.set('asset.purchase_date', e.target.value);
            });
        }

        function renderStatusSelect()
        {
            $('#status-select').select2({
                placeholder: 'Select status',
                width: "100%",
                allowClear: true,
            });

            $('#status-select').on('change', function(e) {
                @this.set('asset.status', e.target.value);
            });
        }
    });
</script>