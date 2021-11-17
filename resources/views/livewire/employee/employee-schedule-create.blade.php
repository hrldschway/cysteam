<div class="flex justify-center text-center py-5 overflow-y-auto">
    <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
        <div class="bg-white mb-5">
            {{-- <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Employee</label>
                <label for="employee_id" class="col-sm-6 col-form-label pr-7">
                    {{ ucwords($employee->first_name) }} {{ ucwords($employee->last_name)}}
                </label>
                <input type="hidden" name="employee_id" value="{{ $employee->id }}">
            </div> --}}

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Employee Shift</label>
                {{-- <input type="text"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Title" wire:model="employee_shift_id"> --}}

                    <div wire:ignore>
                        <select wire:model="employee_shift_id" id="employee-shift"
                            {{-- name="employee_shift_id" --}}
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"  
                            {{-- value="{{ old('employee_shift_id', $employeeSchedule->employee_shift_id ?? null) }}" --}}
                            >
                        </select>
                    </div>

                @error('employee_shift_id') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Start</label>
                <input type="datetime-local"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Title" wire:model="start_at">
                @error('start_at') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            {{-- <div class="form-group row">
                <label class="col-md-4 col-form-label text-md-right">Start:</label>
                <div class="col-md-6">
                    <div class="input-group date">
                        <input  wire:model="start_at" type="text" class="form-control datepicker-inventory" name="start_at" value="{{ old('start_at', isset($employeeSchedule) ? date('m/d/Y', strtotime($employeeSchedule->start_at)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-calendar-check-o"></i>
                            </span>
                        </div>
                        
                        @error('start_at')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div> --}}

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">End</label>
                <input type="datetime-local"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter end" wire:model="end_at">
                @error('end_at') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>  

            {{-- <div class="form-group row">
                <label class="col-md-4 col-form-label text-md-right">End:</label>
                <div class="col-md-6">
                    <div class="input-group date">
                        <input  wire:model="end_at" type="text" class="form-control datepicker-inventory" name="end_at" value="{{ old('end_at', isset($employeeSchedule) ? date('m/d/Y', strtotime($employeeSchedule->end_at)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-calendar-check-o"></i>
                            </span>
                        </div>
                        
                        @error('end_at')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div> --}}
        </div>
        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="closeCreateModal()" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>
            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="store()" type="button"
                    class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Save
                </button>
            </span>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderEmployeeShiftSelect();

            $('#employee-shift').on('change', function (e) {
                @this.set('employee_shift_id', e.target.value);
            });
        });

        function renderEmployeeShiftSelect()
        {
            $('#employee-shift').select2({
                placeholder: 'Select shift.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('employees.employeeShifts') }}",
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

            // if("{{ $selectedEmployeeShift = App\Models\EmployeeShift::find(isset($employeeSchedule) ? $employeeSchedule->employee_shift_id : request()->employeeShiftId) }}") {
            //     let $selected = $("<option selected='selected'></option>")
            //         .val("{{ object_get($selectedEmployeeShift, 'id', request()->employeeShiftId) }}")
            //         .text("{{ object_get($selectedEmployeeShift, 'title', request()->employeeShiftId) }}");
            //     $("#employee_shift_id").append($selected).trigger('change');
            // }
        }
    </script>
@endpush