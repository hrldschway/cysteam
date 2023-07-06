<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Remittance
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Date</label>

            <div wire:ignore class="input-group date">
                <input wire:model="networkFlowOperationRemittance.date" id="warehouse-date" type="text" class="form-control datepicker field"
                    name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('networkFlowOperationRemittance.date')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Remitted to
                </label>
                <div wire:ignore class="flex items-center">
                    <select wire:model.lazy="networkFlowOperationRemittance.remitted_to" id="remitted-to-select"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
                @error('networkFlowOperationRemittance.remitted_to') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-4">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Remitted by
                </label>
                <div wire:ignore class="flex items-center">
                    <select wire:model.lazy="networkFlowOperationRemittance.remitted_by" id="remitted-by-select"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
                @error('networkFlowOperationRemittance.remitted_by') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Payment Method
            </label>

            <div wire:ignore>
                <select wire:model.lazy="networkFlowOperationRemittance.payment_method" class="form-control" id="payment-select">
                    <option value=""></option>
                    @foreach ($paymentMethods as $paymentMethod)
                        <option value="{{ $paymentMethod }}">{{ $paymentMethod }}</option>
                    @endforeach
                </select>
            </div>
            
            @error('networkFlowOperationRemittance.payment_method')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Amount
            </label>

            <input wire:model.lazy="networkFlowOperationRemittance.amount" type="text" placeholder="Enter amount"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('networkFlowOperationRemittance.amount')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        @if($networkFlowOperationRemittance->payment_method == App\Enums\PaymentType::CHECK)
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Bank Name
                </label>

                <input wire:model.lazy="networkFlowOperationRemittance.bank_name" type="text" placeholder="Enter bank name"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                
                @error('networkFlowOperationRemittance.bank_name')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Check Number
                </label>

                <input wire:model.lazy="networkFlowOperationRemittance.check_number" type="text" placeholder="Enter check number"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                
                @error('networkFlowOperationRemittance.check_number')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Check Date</label>

                <div wire:ignore class="input-group date">
                    <input wire:model="networkFlowOperationRemittance.check_date" id="check-date" type="text" class="form-control datepicker field"
                        name="date" readonly placeholder="Select check date" />
                    <div class="input-group-append">
                        <span class="input-group-text">
                            <i class="la la-calendar-check-o"></i>
                        </span>
                    </div>
                </div>
                @error('networkFlowOperationRemittance.check_date')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
        @endif
        
        @if($networkFlowOperationRemittance->payment_method == App\Enums\PaymentType::ONLINE)
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Reference Number
                </label>

                <input wire:model.lazy="networkFlowOperationRemittance.reference_number" type="text" placeholder="Enter reference number"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                
                @error('networkFlowOperationRemittance.reference_number')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        @endif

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
        renderDatepicker();
        renderCheckDatepicker();
        renderRemittedToSelect();
        renderRemittedBySelect();
        renderPaymentMethodsSelect();

        window.addEventListener('render-selects', function() {
            renderCheckDatepicker();
        });

        function renderDatepicker() {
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

            $('#warehouse-date').on('change', function(e) {
                @this.set('networkFlowOperationRemittance.date', e.target.value);
            });
        }

        function renderCheckDatepicker() {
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

            $('#check-date').on('change', function(e) {
                @this.set('networkFlowOperationRemittance.check_date', e.target.value);
            });
        }

        function renderRemittedToSelect()
        {
            $('#remitted-to-select').select2({
                placeholder: 'Select employee.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('employeeCommissions.employees') }}",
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

            $('#remitted-to-select').on('change', function(e) {
                @this.set('networkFlowOperationRemittance.remitted_to', e.target.value);
            });

            if(@this.networkFlowOperationRemittance.remitted_to) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.networkFlowOperationRemittance.remitted_to)
                    .text(@this.remittedToName);
                $("#remitted-to-select").append($newOption).trigger('change');
            }
        }

        function renderRemittedBySelect()
        {
            $('#remitted-by-select').select2({
                placeholder: 'Select employee.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('employeeCommissions.employees') }}",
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

            $('#remitted-by-select').on('change', function(e) {
                @this.set('networkFlowOperationRemittance.remitted_by', e.target.value);
            });

            if(@this.networkFlowOperationRemittance.remitted_by) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.networkFlowOperationRemittance.remitted_by)
                    .text(@this.remittedByName);
                $("#remitted-by-select").append($newOption).trigger('change');
            }
        }

        function renderPaymentMethodsSelect()
        {
            $('#payment-select').select2({
                placeholder: 'Select payment method.',
                width: "100%",
            });

            $('#payment-select').on('change', function(e) {
                @this.set('networkFlowOperationRemittance.payment_method', e.target.value);
            });
        }
    });
</script>