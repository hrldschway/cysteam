<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($inventoryWithdrawal->id)
                    Update
                @else
                    Create
                @endif 
                Inventory Withdrawal
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-1">Employee</label>
            <div wire:ignore class="d-flex">
                <select wire:model.lazy="inventoryWithdrawal.employee_id" id="employee-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
                <a href="{{ route('employees.index') }}" class="btn-sm btn-light ml-2" target="_blank">
                    <i class="icon-xl la la-plus"></i>
                </a>
            </div>
            @error('inventoryWithdrawal.employee_id')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-1">Supplier</label>
            <div wire:ignore class="d-flex">
                <select wire:model.lazy="inventoryWithdrawal.supplier_id" id="supplier-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
                <a href="{{ route('suppliers.index') }}" class="btn-sm btn-light ml-2" target="_blank">
                    <i class="icon-xl la la-plus"></i>
                </a>
            </div>
            @error('inventoryWithdrawal.supplier_id')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div> 

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-1">Customer</label>
            <div wire:ignore class="d-flex">
                <select wire:model.lazy="inventoryWithdrawal.customer_id" id="customer-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
                <a href="{{ route('customers.index') }}" class="btn-sm btn-light ml-2" target="_blank">
                    <i class="icon-xl la la-plus"></i>
                </a>
            </div>
            @error('inventoryWithdrawal.customer_id')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div> 
        
        <div class="mb-2">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-1">Description</label>
            <textarea wire:model.lazy="inventoryWithdrawal.description" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                id="exampleFormControlInput1" placeholder="Enter description"></textarea>
            @error('inventoryWithdrawal.description') <span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div class="mb-8">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-1">Date</label>

            <div wire:ignore class="input-group date">
                <input wire:model="inventoryWithdrawal.date" id="inventory-wtihdrawal-date" type="text" class="form-control datepicker field"
                    name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('inventoryWithdrawal.date')
                <span class="text-red-500">{{ $message }}</span>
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
        renderEmployeesSelect();
        renderSuppliersSelect();
        renderCustomersSelect();
        renderDatepicker();
        
        function renderEmployeesSelect() {
            $('#employee-select').select2({
                placeholder: 'Select an employee.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('employeeBenefits.employees') }}",
                    data: function (params) {
                        var query = {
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

            $('#employee-select').on('change', function(e) {
                @this.set('inventoryWithdrawal.employee_id', e.target.value);
            });

            if(@this.inventoryWithdrawal.employee_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.inventoryWithdrawal.employee_id)
                    .text(@this.employeeName);
                $("#employee-select").append($newOption).trigger('change');
            }
        }

        function renderSuppliersSelect() {
            $('#supplier-select').select2({
                placeholder: 'Select a supplier.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('inventoryWithdrawals.suppliers') }}",
                    data: function (params) {
                        var query = {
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

            $('#supplier-select').on('change', function(e) {
                @this.set('inventoryWithdrawal.supplier_id', e.target.value);
            });

            if(@this.inventoryWithdrawal.supplier_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.inventoryWithdrawal.supplier_id)
                    .text(@this.supplierName);
                $("#supplier-select").append($newOption).trigger('change');
            }
        }

        function renderCustomersSelect() {
            $('#customer-select').select2({
                placeholder: 'Select a customer.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('bookings.customers') }}",
                    data: function (params) {
                        var query = {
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

            $('#customer-select').on('change', function(e) {
                @this.set('inventoryWithdrawal.customer_id', e.target.value);
            });

            if(@this.inventoryWithdrawal.customer_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.inventoryWithdrawal.customer_id)
                    .text(@this.customerName);
                $("#customer-select").append($newOption).trigger('change');
            }
        }

        function renderDatepicker() {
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

            $('#inventory-wtihdrawal-date').on('change', function(e) {
                @this.set('inventoryWithdrawal.date', e.target.value);
            });
        }
    });
</script>
