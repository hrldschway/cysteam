<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                {{ $networkFlowOperation->type }}
            </h3>
        </div>
    </div>

    <div class="card-body">

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Date</label>

            <div wire:ignore class="input-group date">
                <input wire:model="networkFlowOperationDelivery.date" id="warehouse-date" type="text" class="form-control datepicker field"
                    name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('networkFlowOperationDelivery.date')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Received By
            </label>

            <input wire:model.lazy="networkFlowOperationDelivery.received_by" type="text" placeholder="Enter received by"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('networkFlowOperationDelivery.received_by')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Plate Number
            </label>

            <input wire:model.lazy="networkFlowOperationDelivery.plate_number" type="text" placeholder="Enter plate number"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('networkFlowOperationDelivery.plate_number')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Driver
            </label>

            <input wire:model.lazy="networkFlowOperationDelivery.driver" type="text" placeholder="Enter driver"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('networkFlowOperationDelivery.driver')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Employee
                </label>
                <div wire:ignore class="flex items-center">
                    <select wire:model.lazy="networkFlowOperationDelivery.employee_id" id="employee-select"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
                @error('networkFlowOperationDelivery.employee_id') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="bg-white-50 flex justify-end">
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
                @this.set('networkFlowOperationDelivery.date', e.target.value);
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
                @this.set('networkFlowOperationDelivery.employee_id', e.target.value);
            });

            if(@this.networkFlowOperationDelivery.employee_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.networkFlowOperationDelivery.employee_id)
                    .text(@this.selectedEmployeeName);
                $("#employee-select").append($newOption).trigger('change');
            }
        }
    });
</script>