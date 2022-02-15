<div>
    <div class="flex justify-center text-center py-5 overflow-y-auto">
        <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white mb-5">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Ingredient
                    </label>

                    <div wire:ignore>
                        <select wire:model="ingredient_id" id="ingredient"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        </select>
                    </div>
    
                    @error('ingredient_id') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Quantity</label>
                    <input type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter Quantity" wire:model="quantity">
                    @error('quantity') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Cost</label>
                    <input type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter Cost" wire:model="cost">
                    @error('cost') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Unit of Measurement
                    </label>

                    <div wire:ignore>
                        <select wire:model="unit_of_measurement" id="unit_of_measurement"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                            <option value=""></option>
                            @foreach ($unitOfMeasurements as $uom)
                                <option value="{{ $uom }}">
                                    {{ $uom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
    
                    @error('unit_of_measurement') <span class="text-red-500">{{ $message }}</span> @enderror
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
    {{-- <script>
        $(document).on('change','#employee-shift',function (e){
            @this.set('employee_shift_id', e.target.value);
        });
        
        $(document).ready(function() {
            window.addEventListener('load-shifts', event => {
                console.log('open');
                renderEmployeeShiftSelect();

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
                }
            })

            $('#close_modal').click(function () {
                $('#employee-shift').val(null).trigger('change');
                console.log('close');
            });

            $('#save_schedule').click(function () {
                $('#employee-shift').val(null).trigger('change');
                console.log('save');
            })
        });
    </script> --}}
    <script>
        $(document).ready(function() {
            renderUnitOfMeasurement();

            $('#unit_of_measurement').on('change', function(e) {
                @this.set('unit_of_measurement', e.target.value);
            });
        });

        function renderUnitOfMeasurement() {
            $('#unit_of_measurement').select2({
                placeholder: 'Select Unit of Measurement.',
                width: '100%',
                allowClear: true,
                dropdownAutoWidth: false,
            });
        }

        window.addEventListener('reset-unit-of-measurement', event => {
            $('#unit_of_measurement').val(null).trigger('change');
        })
    </script>
@endpush