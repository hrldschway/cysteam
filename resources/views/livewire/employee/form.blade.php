<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($employee->id)
                    Update
                @else
                    Create
                @endif
                Employee
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-12 d-flex">
                <div class="col-md-6 pl-0">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            First Name
                        </label>
            
                        <input wire:model.lazy="employee.first_name" type="text" placeholder="Enter first name"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        
                        @error('employee.first_name')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
            
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Middle Name
                        </label>
            
                        <input wire:model.lazy="employee.middle_name" type="text" placeholder="Enter middle name"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        
                        @error('employee.middle_name')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
            
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Last Name
                        </label>
            
                        <input wire:model.lazy="employee.last_name" type="text" placeholder="Enter last name"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        
                        @error('employee.last_name')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
            
                    <div class="mb-4">
                        <label for="exampleFormControlInput1"
                            class="block text-gray-700 text-sm font-bold mb-2">Gender</label>
                        <div wire:ignore>
                            <select wire:model.lazy="employee.gender" id="gender-select"
                                class="form-control searchable-select">
                                <option value=""></option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        @error('employee.gender')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6 pr-0">
                    <div class="mb-4">
                        <label for="exampleFormControlInput1"
                            class="block text-gray-700 text-sm font-bold mb-2">Birthday</label>
            
                        <div wire:ignore class="input-group date">
                            <input wire:model="employee.birthday" id="birthday-datepicker" type="text" class="form-control datepicker field"
                                name="date" readonly placeholder="Select date" />
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="la la-calendar-check-o"></i>
                                </span>
                            </div>
                        </div>
                        @error('employee.birthday')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
            
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Contact Number
                        </label>
            
                        <input wire:model.lazy="employee.contact_number" type="text" placeholder="Enter contact number"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        
                        @error('employee.contact_number')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
            
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Address
                        </label>
            
                        <input wire:model.lazy="employee.address" type="text" placeholder="Enter address"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        
                        @error('employee.address')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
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
        renderGenderSelect()

        function renderInventoryAtDatepicker() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "bottom left",
                    templates: arrows,
                    width: "150px"
                });
            });

            $('#birthday-datepicker').on('change', function(e) {
                @this.set('employee.birthday', e.target.value);
            });
        }

        function renderGenderSelect() {
            $('#gender-select').select2({
                placeholder: 'Select gender.',
                width: "100%",
            });

            $('#gender-select').on('change', function(e) {
                @this.set('employee.gender', e.target.value);
            });
        }
    });
</script>