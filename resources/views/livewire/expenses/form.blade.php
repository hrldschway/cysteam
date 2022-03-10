<div>
    <div class="flex justify-center text-center py-5 overflow-y-auto">
        <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white mb-5">

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Employee
                    </label>
                    <div wire:ignore>
                        <select wire:model="employee_id" id="employee"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        </select>
                    </div>
                    @error('employee_id') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Employee
                    </label>
                    <div wire:ignore>
                        <select wire:model="employee_id" id="employee"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        </select>
                    </div>
                    @error('employee_id') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

            </div>
        </div>
    </div>
</div>



@push('scripts')
    <script>
        $(document).ready(function() {
            window.addEventListener('load-employees', event => {
                console.log('open');
                renderEmployeeSelect();

                function renderEmployeeSelect()
                {
                    $('#employee').select2({
                        placeholder: 'Select Employee.',
                        width: "100%",
                        allowClear: true,
                        ajax: {
                            url: "{{ route('employeeBenefits.employees') }}",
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
                }
            })
            $('#close_modal').click(function () {
                $('#employee').val(null).trigger('change');
                console.log('close');
            });

            $('#save_schedule').click(function () {
                $('#employee').val(null).trigger('change');
                console.log('save');
            })
        });
    </script>
@endpush