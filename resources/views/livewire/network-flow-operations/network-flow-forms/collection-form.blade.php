<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Collection
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                State
            </label>

            <div wire:ignore>
                <select wire:model="networkFlowOperationCollection.state" id="collection-state-select">
                    <option value=""></option>
                    @foreach ($collectionStates as $collectionState)
                        <option value="{{ $collectionState }}">{{ $collectionState }}</option>
                    @endforeach
                </select>
            </div>
            
            @error('networkFlowOperationCollection.state')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        @if($networkFlowOperationCollection->state && $networkFlowOperationCollection->state != App\Enums\NFOCollectionState::COLLECTION_FAILED)
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Payment Method
                </label>
                
                <input readonly value="{{ $networkFlowOperationCollection->payment_method }}" class="form-control">
                
                @error('networkFlowOperationCollection.payment_method')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        @endif

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Date</label>

            <div wire:ignore class="input-group date">
                <input wire:model="networkFlowOperationCollection.date" id="warehouse-date" type="text" class="form-control datepicker field"
                    name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('networkFlowOperationCollection.date')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Employee
                </label>
                <div wire:ignore class="flex items-center">
                    <select wire:model.lazy="networkFlowOperationCollection.employee_id" id="employee-select"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
                @error('networkFlowOperationCollection.employee_id') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>

        @if($networkFlowOperationCollection->state && $networkFlowOperationCollection->state != App\Enums\NFOCollectionState::COLLECTION_FAILED)
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Collected from
                </label>

                <input wire:model.lazy="networkFlowOperationCollection.collected_from" type="text" placeholder="Enter collected from"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                
                @error('networkFlowOperationCollection.collected_from')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        @endif

        @if($networkFlowOperationCollection->state == App\Enums\NFOCollectionState::COLLECTED_WITH_CASH && $networkFlowOperationCollection->state != App\Enums\NFOCollectionState::COLLECTION_FAILED)
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Amount
                </label>

                <input wire:model.lazy="networkFlowOperationCollection.amount" type="text" placeholder="Enter amount"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                
                @error('networkFlowOperationCollection.amount')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        @endif

        @if($networkFlowOperationCollection->state == App\Enums\NFOCollectionState::COLLECTED_WITH_CHECK && $networkFlowOperationCollection->state != App\Enums\NFOCollectionState::COLLECTION_FAILED)
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Amount
                </label>

                <input wire:model.lazy="networkFlowOperationCollection.amount" type="text" placeholder="Enter amount"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                
                @error('networkFlowOperationCollection.amount')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Bank Name
                </label>

                <input wire:model.lazy="networkFlowOperationCollection.bank_name" type="text" placeholder="Enter bank name"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                
                @error('networkFlowOperationCollection.bank_name')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Check Number
                </label>

                <input wire:model.lazy="networkFlowOperationCollection.check_number" type="text" placeholder="Enter check number"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                
                @error('networkFlowOperationCollection.check_number')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        @endif

        @if($networkFlowOperationCollection->state == App\Enums\NFOCollectionState::COLLECTED_WITH_ONLINE && $networkFlowOperationCollection->state != App\Enums\NFOCollectionState::COLLECTION_FAILED)
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Reference Number
                </label>

                <input wire:model.lazy="networkFlowOperationCollection.reference_number" type="text" placeholder="Enter reference number"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                
                @error('networkFlowOperationCollection.reference_number')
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
        renderInventoryAtDatepicker();
        renderEmployeeSelect();
        renderCollectionStatesSelect();
        renderPaymentMethodsSelect();

        window.addEventListener('render-selects', function() {
                renderEmployeeSelect();
                renderPaymentMethodsSelect();
            });

        function renderInventoryAtDatepicker() {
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
                @this.set('networkFlowOperationCollection.date', e.target.value);
            });
        }

        function renderEmployeeSelect()
        {
            $('#employee-select').select2({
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

            $('#employee-select').on('change', function(e) {
                @this.set('networkFlowOperationCollection.employee_id', e.target.value);
            });

            if(@this.networkFlowOperationCollection.employee_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.networkFlowOperationCollection.employee_id)
                    .text(@this.selectedEmployeeName);
                $("#employee-select").append($newOption).trigger('change');
            }
        }

        function renderCollectionStatesSelect()
        {
            $('#collection-state-select').select2({
                placeholder: 'Select state.',
                width: "100%",
            });

            $('#collection-state-select').on('change', function(e) {
                @this.set('networkFlowOperationCollection.state', e.target.value);
            });
        }

        function renderPaymentMethodsSelect()
        {
            $('#payment-method-select').select2({
                placeholder: 'Select payment method.',
                width: "100%",
            });

            $('#payment-method-select').on('change', function(e) {
                @this.set('networkFlowOperationCollection.payment_method', e.target.value);
            });
        }
    });
</script>