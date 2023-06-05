<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($employeeCommission->id)
                    Update
                @else
                    Create
                @endif 
                Employee Commission
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="bg-white mb-5">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Source
                </label>
                <div wire:ignore class="flex items-center">
                    @if ($employeeCommission->id)
                        <input readonly value="{{ class_basename($employeeCommission->source_type) }}"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    @else
                        <select wire:model.lazy="employeeCommission.source_type" id="source-select" class="form-control searchable-select">
                            <option value="{{ null }}">Select Source</option>
                            <option value="{{ App\Models\User::class }}">User</option>
                            <option value="{{ App\Models\Team::class }}">Team</option>
                            <option value="{{ App\Models\Salesperson::class }}">Salesperson</option>
                            <option value="{{ App\Models\Employee::class }}">Employee</option>
                        </select>
                    @endif
                </div>
                @error('employeeCommission.source_type') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>

        @if($employeeCommission->source_type)
            <div class="bg-white mb-5">
                <div class="mb-3">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Employee
                    </label>
                    <div wire:ignore class="flex items-center">
                        @if ($employeeCommission->id)
                            <input readonly value="{{ class_basename($employeeCommission->name) }}"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        @else
                            <select wire:model.lazy="employeeCommission.source_id" id="employee-select"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            </select>
                        @endif
                    </div>
                    @error('employeeCommission.source_id') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>
        @endif
        
        @if($employeeCommission->source_type)
            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Commission Type</label>
                <div wire:ignore>
                    @if ($employeeCommission->id)
                        <input readonly value="{{ $employeeCommission->commission_type }}"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    @else
                        <select wire:model.lazy="employeeCommission.commission_type" id="commission-type"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        </select>
                    @endif
                </div>
                @error('employeeCommission.commission_type')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
        @endif

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Description</label>
            <textarea wire:model.lazy="employeeCommission.description" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                id="exampleFormControlInput1" placeholder="Enter Description"></textarea>
            @error('employeeCommission.description') <span class="text-red-500">{{ $message }}</span>@enderror
        </div>
        

        <div class="mb-8">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Target Percentage:
            </label>

            <input wire:model.lazy="employeeCommission.percentage" type="number" placeholder="Enter percentage"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('employeeCommission.percentage')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-8">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Target Amount:
            </label>

            <input wire:model.lazy="employeeCommission.target_amount" type="number" placeholder="Enter target amount"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('employeeCommission.target_amount')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-8">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Commission Amount:
            </label>

            <input wire:model.lazy="employeeCommission.commission_amount" type="number" placeholder="Enter target amount"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('employeeCommission.commission_amount')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Month:
            </label>

            <div wire:ignore class="input-group date">
                <input wire:model="oldMonth" id="month-year" type="text" class="form-control datepicker field"
                    name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('employeeCommission.month')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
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
        renderSourceTypeSelect();
        renderSourceIdSelect();
        renderDatePicker();

        window.addEventListener('render-employee-select', function() {
                renderSourceIdSelect();
                renderCommissionTypeSelect();
            });

        function renderSourceTypeSelect()
        {
            $('#source-select').select2({
                placeholder: 'Select source.',
                width: "100%",
                // disabled: @this.loanPenalty.id ? true : false,
            });

            let selected = $("<option selected='selected'></option>")
                .val(@this.employeeCommission.source_type)
                .text("{{ class_basename($employeeCommission->source_type) }}");
            $("#source-select").append(selected).trigger('change');

            $('#source-select').on('change', function(e) {
                @this.set('employeeCommission.source_type', e.target.value);
            });
        }

        function renderSourceIdSelect()
        {
            $('#employee-select').select2({
                placeholder: 'Select employee.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: @this.url,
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
                @this.set('employeeCommission.source_id', e.target.value);
            });

            if(@this.employeeCommission.source_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.employeeCommission.source_id)
                    .text(@this.selectedEmployeeName);
                $("#employee-select").append($newOption).trigger('change');
            }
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

            $('#month-year').on('change', function(e) {
                @this.set('employeeCommission.month', e.target.value);
            });
        }
        
        function renderCommissionTypeSelect() {
            $('#commission-type').select2({
                placeholder: 'Select a commission type.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('employeeCommissions.commissionTypes') }}",
                    data: function (params) {
                        var query = {
                            source_type: @this.employeeCommission.source_type,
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

            $('#commission-type').on('change', function(e) {
                @this.set('employeeCommission.commission_type', e.target.value);
            });

            if(@this.employeeCommission.commission_type) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.employeeCommission.commission_type)
                    .text("{{ Str::upper($employeeCommission->commission_type) }}");
                $("#employee-select").append($newOption).trigger('change');
            }
        }
    });
</script>
