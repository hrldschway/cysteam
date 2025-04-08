<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($borrower->id)
                    Update
                @else
                    Create
                @endif 
                Borrower
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-6 d-flex flex-column">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        First Name
                    </label>
    
                    <input wire:model.lazy="customer.first_name" type="text" placeholder="Enter first name"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                    @error('customer.first_name')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Middle Name
                    </label>
    
                    <input wire:model.lazy="customer.middle_name" type="text"
                        placeholder="Enter middle name (OPTIONAL)"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                    @error('customer.middle_name')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Last Name
                    </label>
    
                    <input wire:model.lazy="customer.last_name" type="text" placeholder="Enter last name"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                    @error('customer.last_name')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Company
                    </label>

                    <input wire:model.lazy="customer.company" type="text"
                        placeholder="Enter contact number (OPTIONAL)"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('customer.company')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Borrower Prefix
                    </label>
        
                    <div wire:ignore>
                        <select wire:model="borrower.borrower_prefix" id="borrower_prefix"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
        
                            <option value=""></option>
                            @foreach ($borrowerPrefixTypes as $borrowerPrefixType)
                                <option value="{{ $borrowerPrefixType }}">
                                    {{ ucwords($borrowerPrefixType) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
        
                    @error('borrower.borrower_prefix') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="col-md-6">
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Contact No.
                    </label>

                    <input wire:model.lazy="customer.contact_number" type="text"
                        placeholder="Enter contact number (OPTIONAL)"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('customer.contact_number')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Email
                    </label>

                    <input wire:model.lazy="customer.email" type="text" placeholder="Enter email (OPTIONAL)"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('customer.email')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Working Status
                    </label>
        
                    <div wire:ignore>
                        <select wire:model="borrower.working_status" id="working_status"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
        
                            <option value=""></option>
                            @foreach ($workingStatuses as $workingStatus)
                                <option value="{{ $workingStatus }}">
                                    {{ str_replace('_', ' ', App\Enums\WorkingStatus::getKey($workingStatus)) }} -
                                    ({{ ucwords($workingStatus) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
        
                    @error('borrower.working_status') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Street
                    </label>

                    <input wire:model.lazy="customer.street" type="text" placeholder="Enter street (OPTIONAL)"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('customer.street')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Municipality
                    </label>
                    <div wire:ignore class="d-flex align-items-center">
                        <select wire:model.lazy="customer.municipality_id" id="municipality-select"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        </select>
                        <a href="{{ route('municipalities.index') }}" class="btn-sm btn-light ml-2" target="_blank">
                            <i class="flaticon-add icon-md"></i>
                        </a>
                    </div>
                    @error('customer.municipality_id')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        @if ($customer->municipality_id)
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Barangay
                </label>
                <div wire:ignore class="d-flex align-items-center">
                    <select wire:model.lazy="customer.barangay_id" id="barangay-select" class="form-control">
                    </select>
                    <a href="{{ route('barangays.index') }}" class="btn-sm btn-light ml-2" target="_blank">
                        <i class="flaticon-add icon-md"></i>
                    </a>
                </div>
                @error('customer.barangay_id')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
        @endif

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Description</label>
            <textarea class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                id="exampleFormControlInput1" placeholder="Enter Description (OPTIONAL)" wire:model.lazy="borrower.description"></textarea>
            @error('borrower.description') <span class="text-red-500">{{ $message }}</span>@enderror
        </div>
        <div class="bg-white-50 flex justify-end">
            <span class="flex rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex rounded-md ml-3 w-auto">
                <button wire:click.prevent="saveBorrower" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="saveBorrower">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="saveBorrower" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="saveBorrower">Saving...</span>
                    </div>
                    <span wire:loading.remove wire:target="saveBorrower">Save</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderMunicipalitySelect();
        renderBarangaySelect();
        renderWorkingStatus();
        renderBorrowerPrefix();

        window.addEventListener('render-barangay-select', function(e) {
            renderBarangaySelect(e.detail);
        });

        function renderMunicipalitySelect() {
            $('#municipality-select').select2({
                placeholder: 'Select municipality (OPTIONAL)',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('customers.municipalities') }}",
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

            $('#municipality-select').on('change', function(e) {
                @this.set('customer.municipality_id', e.target.value);
            });

            if (@this.customer.municipality_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.customer.municipality_id)
                    .text(@this.municipalityName);
                $("#municipality-select").append($newOption).trigger('change');
            }
        }

        function renderBarangaySelect(municipalityId) {
            $('#barangay-select').select2({
                placeholder: 'Select barangay (OPTIONAL)',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "/customers/municipality/" + municipalityId + "/barangays",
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

            $('#barangay-select').on('change', function(e) {
                @this.set('customer.barangay_id', e.target.value);
            });

            if (@this.customer.barangay_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.customer.barangay_id)
                    .text(@this.barangayName);
                $("#barangay-select").append($newOption).trigger('change');
            }
        }

        function renderBorrowerPrefix() {
            $('#borrower_prefix').select2({
                placeholder: 'Select Working Status.',
                width: '100%',
                allowClear: true,
                dropdownAutoWidth: false,
            });

            $('#borrower_prefix').on('change', function(e) {
                @this.set('borrower.borrower_prefix', e.target.value);
            });
        }

        function renderWorkingStatus() {
            $('#working_status').select2({
                placeholder: 'Select Working Status.',
                width: '100%',
                allowClear: true,
                dropdownAutoWidth: false,
            });

            $('#working_status').on('change', function(e) {
                @this.set('borrower.working_status', e.target.value);
            });
        }

        function renderCustomerSelect()
        {
            $('#customer').select2({
                placeholder: 'Select Customer.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('borrowers.customers') }}",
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
            
            $('#customer').on('change', function(e) {
                @this.set('customer_id', e.target.value);
            });
        }
    })
</script>
