<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($customer->id)
                    Update
                @else
                    Create
                @endif
                Customer
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="col-md-12 row">
            <div class="col-md-4">
                @switch(1)
                    @case(config('modules.lending'))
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
                    @break

                    @case(config('modules.retail'))
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                Name
                            </label>

                            <input wire:model.lazy="customer.name" type="text" placeholder="Enter name"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                            @error('customer.name')
                                <span class="text-red-500">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    @break

                    @default
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                Personnel Name
                            </label>

                            <input wire:model.lazy="customer.personnel_name" type="text" placeholder="Enter name"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                            @error('customer.personnel_name')
                                <span class="text-red-500">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                @endswitch

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Company
                    </label>

                    <input wire:model.lazy="customer.company" type="text" placeholder="Enter company"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('customer.company')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Extension Name
                    </label>

                    <input wire:model.lazy="customer.extension_name" type="text"
                        placeholder="Enter extension name (OPTIONAL)"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('customer.extension_name')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                @if (!config('modules.lending'))
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Customer Category
                        </label>
                        <div wire:ignore class="d-flex align-items-center">
                            <select wire:model.lazy="customer.customer_category_id" id="customer-category-select"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            </select>
                            <a href="{{ route('customerCategories.index') }}" class="btn-sm btn-light ml-2"
                                target="_blank">
                                <i class="flaticon-add icon-md"></i>
                            </a>
                        </div>
                        @error('customer.customer_category_id')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Company Details
                        </label>

                        <input wire:model.lazy="customer.details" type="text"
                            placeholder="Enter company details (OPTIONAL)"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('customer.details')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                @endif
            </div>
            <div class="col-md-4">
                @if (config('modules.lending'))
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Customer Category
                        </label>
                        <div wire:ignore class="d-flex align-items-center">
                            <select wire:model.lazy="customer.customer_category_id" id="customer-category-select"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            </select>
                            <a href="{{ route('customerCategories.index') }}" class="btn-sm btn-light ml-2"
                                target="_blank">
                                <i class="flaticon-add icon-md"></i>
                            </a>
                        </div>
                        @error('customer.customer_category_id')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Company Details
                        </label>

                        <input wire:model.lazy="customer.details" type="text"
                            placeholder="Enter company details (OPTIONAL)"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('customer.details')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                @endif
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Street
                    </label>

                    <input wire:model.lazy="customer.street" type="text" placeholder="Enter street"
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

                @if (!config('modules.lending'))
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
                            Birthday:
                        </label>

                        <div wire:ignore class="input-group date">
                            <input wire:model="oldBirthday" id="birthday-date" type="text"
                                class="form-control datepicker field" name="date" readonly
                                placeholder="Select date" />
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="la la-calendar-check-o"></i>
                                </span>
                            </div>
                        </div>
                        @error('customer.date_of_birth')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                @endif
            </div>
            <div class="col-md-4">
                @if (config('modules.lending'))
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
                            Birthday:
                        </label>

                        <div wire:ignore class="input-group date">
                            <input wire:model="oldBirthday" id="birthday-date" type="text"
                                class="form-control datepicker field" name="date" readonly
                                placeholder="Select date" />
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="la la-calendar-check-o"></i>
                                </span>
                            </div>
                        </div>
                        @error('customer.date_of_birth')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                @endif
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        TIN
                    </label>

                    <input wire:model.lazy="customer.tin" type="text" placeholder="Enter TIN (OPTIONAL)"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('customer.tin')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                @if (!config('modules.lending'))
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Mode Of Payment
                        </label>
                        <div wire:ignore class="flex items-center">
                            <select wire:model.lazy="customer.mode_of_payment" id="mode-of-payment-select"
                                class="form-control searchable-select">
                                <option value=""></option>
                                @foreach ($modeOfPayments as $modeOfPayment)
                                    <option value="{{ $modeOfPayment }}">{{ $modeOfPayment }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('customer.mode_of_payment')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Payment Terms
                        </label>
                        <div wire:ignore class="flex items-center">
                            <select wire:model.lazy="customer.payment_terms" id="payment-terms-select"
                                class="form-control searchable-select">
                                <option value=""></option>
                                @foreach ($paymentTerms as $paymentTerm)
                                    <option value="{{ $paymentTerm }}">
                                        ({{ str_replace('_', ' ', App\Enums\PaymentTerms::getKey($paymentTerm)) }}) -
                                        {{ $paymentTerm }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('customer.payment_terms')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Credit Limit:
                        </label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    ₱
                                </span>
                            </div>
                            <input wire:model="customer.credit_limit" type="number" class="form-control text-right"
                                name="credit_limit" placeholder="Enter credit limit">

                            @error('customer.credit_limit')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>


                    <div class="mb-8">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Is Key Account:
                        </label>

                        <span class="switch switch-success switch-sm">
                            <label>
                                <input wire:model="isKeyAccount" type="checkbox" checked="checked" name="select" />
                                <span></span>
                            </label>
                        </span>

                        @error('isKeyAccount')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                @endif
            </div>
        </div>


        <div class="bg-white-50 flex justify-end">
            <span class="flex rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex rounded-md ml-3 w-auto">
                <button wire:click.prevent="save"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                    wire:loading.attr="disabled" wire:target="save">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2"
                            role="status" aria-hidden="true"></span>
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
        renderCustomerCategory();
        renderMunicipalitySelect();
        renderBirthdayPicker();
        renderModeOfPaymentSelect();
        renderPaymentTermsSelect();
        renderBarangaySelect();

        window.addEventListener('render-barangay-select', function(e) {
            renderBarangaySelect(e.detail);
        });

        function renderCustomerCategory() {
            $('#customer-category-select').select2({
                placeholder: 'Select category.',
                width: "100%",
                autoClear: true,
                ajax: {
                    url: "{{ route('customers.customerCategories') }}",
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

            let selected = $("<option selected='selected'></option>")
                .val(@this.customer.customer_category_id)
                .text("{{ class_basename($customerCategoryName) }}");
            $("#customer-category-select").append(selected).trigger('change');

            $('#customer-category-select').on('change', function(e) {
                @this.set('customer.customer_category_id', e.target.value);
            });
        }

        function renderMunicipalitySelect() {
            $('#municipality-select').select2({
                placeholder: 'Select municipality.',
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
                placeholder: 'Select barangay.',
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

        function renderBirthdayPicker() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "top left",
                    templates: arrows
                });
            });

            $('#birthday-date').on('change', function(e) {
                @this.set('oldBirthday', e.target.value);
            });
        }

        function renderModeOfPaymentSelect() {
            $('#mode-of-payment-select').select2({
                placeholder: 'Select a mode of payment.',
                width: "100%",
                allowClear: true,
            });

            $('#mode-of-payment-select').on('change', function(e) {
                @this.set('customer.mode_of_payment', e.target.value);
            });
        }

        function renderPaymentTermsSelect() {
            $('#payment-terms-select').select2({
                placeholder: 'Select a payment term.',
                width: "100%",
                allowClear: true,
            });

            $('#payment-terms-select').on('change', function(e) {
                @this.set('customer.payment_terms', e.target.value);
            });
        }
    });
</script>
