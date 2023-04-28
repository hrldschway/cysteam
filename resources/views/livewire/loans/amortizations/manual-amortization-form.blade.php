<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Create Manual Amortization
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Year
            </label>
            <div class="flex items-center">
                <input wire:model="amortization.year"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            </div>
            @error('amortization.year')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Month
            </label>
            <div wire:ignore>
                <div wire:ignore>
                    <select wire:model="amortization.month" id="month-select"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        @foreach ($months as $month => $monthLabel)
                            <option value="{{ $month }}">
                                {{ $monthLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Delivery Date:
            </label>

            <div class="flex items-center">
                <div class="input-group date">
                    <input wire:model.lazy="amortization.due_date" id="due-date" type="text"
                        class="form-control datepicker @error('amortization.due_date') is-invalid @enderror"
                        name="amortization.due_date" readonly placeholder="Select date (OPTIONAL)" />
                    <div class="input-group-append">
                        <span class="input-group-text">
                            <i class="la la-calendar-check-o"></i>
                        </span>
                    </div>

                    @error('amortization.due_date')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Principal Amount
            </label>
            <div class="flex items-center">
                <input wire:model="amortization.principal_amount"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            </div>
            @error('amortization.principal_amount')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Interest
            </label>
            <div class="flex items-center">
                <input wire:model="amortization.interest"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            </div>
            @error('amortization.interest')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Vat
            </label>
            <div class="flex items-center">
                <input wire:model="amortization.vat"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            </div>
            @error('amortization.vat')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Running Balance
            </label>
            <div class="flex items-center">
                <input wire:model="amortization.running_balance"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            </div>
            @error('amortization.running_balance')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white 
                    leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue 
                    transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="confirmSaveManualAmortization"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                    wire:loading.attr="disabled" wire:target="confirmSaveManualAmortization">
                    <span wire:loading wire:target="confirmSaveManualAmortization"
                        class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span wire:loading.remove wire:target="confirmSaveManualAmortization">
                        Save
                    </span>
                </button>
            </span>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            renderCustomerSelect();
            renderWorkingStatus();
            renderDatePicker();

            function renderWorkingStatus() {
                $('#month-select').select2({
                    placeholder: 'Select Month.',
                    width: '100%',
                    allowClear: true,
                    dropdownAutoWidth: false,
                });

                $('#month-select').on('change', function(e) {
                    @this.set('amortization.month', e.target.value);
                });
            }

            function renderCustomerSelect() {
                $('#customer').select2({
                    placeholder: 'Select Customer.',
                    width: "100%",
                    allowClear: true,
                    ajax: {
                        url: "{{ route('borrowers.customers') }}",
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

                $('#customer').on('change', function(e) {
                    @this.set('customer_id', e.target.value);
                });
            }

            function renderDatePicker() {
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

                $('#due-date').on('change', function(e) {
                    @this.set('amortization.due_date', e.target.value);
                });
            }
        })
    </script>
