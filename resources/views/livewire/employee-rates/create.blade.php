<div>
    <form wire:submit.prevent="store">
        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white mb-5">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>

                        <input wire:model.lazy="name" type="text" autocomplete="off" placeholder="Enter name"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('name') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Employee Type
                        </label>
    
                        <div wire:ignore>
                            <select wire:model="employee_type" id="employee_type"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                                <option value=""></option>
                                @foreach ($employeeTypes as $employeeType)
                                    <option value="{{ $employeeType }}">
                                        {{ str_replace('_', ' ', App\Enums\EmployeeType::getKey($employeeType)) }} -
                                        ({{ ucwords($employeeType) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
        
                        @error('employee_type') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Salary Rate</label>

                        <input wire:model.lazy="salary_rate" type="text" autocomplete="off" placeholder="Enter salary rate"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('salary_rate') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Pay Type
                        </label>
    
                        <div wire:ignore>
                            <select wire:model="pay_type" id="pay_type"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                                <option value=""></option>
                                @foreach ($payTypes as $payType)
                                    <option value="{{ $payType }}">
                                        {{ str_replace('_', ' ', App\Enums\PayType::getKey($payType)) }} -
                                        ({{ ucwords($payType) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
        
                        @error('pay_type') <span class="text-red-500">{{ $message }}</span> @enderror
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
                        <button type="submit" id="ingredient"
                            class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Save
                        </button>
                    </span>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderEmployeeType();
            renderPayType();

            function renderEmployeeType() {
                $('#employee_type').select2({
                    placeholder: 'Select Employee Type.',
                    width: '100%',
                    allowClear: true,
                    dropdownAutoWidth: false,
                });
            }

            function renderPayType() {
                $('#pay_type').select2({
                    placeholder: 'Select Pay Type.',
                    width: '100%',
                    allowClear: true,
                    dropdownAutoWidth: false,
                });
            }

            $('#employee_type').on('change', function(e) {
                @this.set('employee_type', e.target.value);
            });

            $('#pay_type').on('change', function(e) {
                @this.set('pay_type', e.target.value);
            });
        });

        window.addEventListener('reset-selected-employee-type', event => {
            $('#employee_type').val(null).trigger('change');
        })

        window.addEventListener('reset-selected-pay-type', event => {
            $('#pay_type').val(null).trigger('change');
        })
    </script>
@endpush