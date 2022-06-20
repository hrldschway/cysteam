<div>
    <div class="flex justify-center text-center py-5 overflow-y-auto">
        <div
            class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white mb-5">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Employee Shift
                    </label>

<<<<<<< HEAD
                    <div wire:ignore>
                        <select wire:model.lazy="employee_shift_id" id="employee-shift"
=======
                    <div wire:ignore class="d-flex">
                        <select wire:model="employee_shift_id" id="employee-shift"
>>>>>>> develop
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        </select>
                        <a href="{{ route('employeeShifts.index') }}" class="btn-sm btn-light ml-2" target="_blank">
                            <i class="icon-xl la la-plus"></i>
                        </a>
                    </div>

                    @error('employee_shift_id')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Start</label>
                    <input wire:model.lazy="start_at" type="date"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    @error('start_at')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">End</label>
                    <input wire:model.lazy="end_at" type="date"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    @error('end_at')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div wire:ignore class="bg-white-50 flex justify-end">
                <span class="flex w-full rounded-md mt-0 w-auto">
                    <button wire:click="closeCreateModal()" type="button" id="close_modal"
                        class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                        Close
                    </button>
                </span>

                <span class="flex w-full rounded-md ml-3 w-auto">
                    <button wire:click.prevent="store()" type="button" id="save_schedule"
                        class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                        Save
                    </button>
                </span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).on('change', '#employee-shift', function(e) {
            @this.set('employee_shift_id', e.target.value);
        });

        $(document).ready(function() {
            window.addEventListener('load-shifts', event => {
                renderEmployeeShiftSelect();

                function renderEmployeeShiftSelect() {
                    $('#employee-shift').select2({
                        placeholder: 'Select shift.',
                        width: "100%",
                        allowClear: true,
                        ajax: {
                            url: "{{ route('employees.employeeShifts') }}",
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
                }
            })

            $('#close_modal').click(function() {
                $('#employee-shift').val(null).trigger('change');
                console.log('close');
            });

            $('#save_schedule').click(function() {
                $('#employee-shift').val(null).trigger('change');
                console.log('save');
            })
        });
        window.addEventListener('reset-selected-employee-shift', event => {
            $('#employee-shift').val(null).trigger('change');
        })
    </script>
@endpush
