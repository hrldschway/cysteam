<div>
    <div class="flex justify-center text-center py-5 overflow-y-auto">
        <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white mb-5">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Employee
                    </label>

                    <div wire:ignore class="d-flex">
                        <select wire:model.lazy="employee_id" id="employee"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        </select>
                        <a href="{{ route('employees.create') }}" class="btn-sm btn-light ml-2" target="_blank">
                            <i class="icon-xl la la-plus"></i>
                        </a>
                    </div>
    
                    @error('employee_id') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Supplier
                    </label>

                    <div wire:ignore class="d-flex">
                        <select wire:model.lazy="supplier_id" id="supplier"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        </select>
                        <a href="{{ route('suppliers.create') }}" class="btn-sm btn-light ml-2" target="_blank">
                            <i class="icon-xl la la-plus"></i>
                        </a>
                    </div>
    
                    @error('supplier_id') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Customer
                    </label>

                    <div wire:ignore class="d-flex">
                        <select wire:model.lazy="customer_id" id="customer"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        </select>
                        <a href="{{ route('customers.create') }}" class="btn-sm btn-light ml-2" target="_blank">
                            <i class="icon-xl la la-plus"></i>
                        </a>
                    </div>
    
                    @error('customer_id') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
    
                    <textarea wire:model.lazy="description" type="text" placeholder="Enter Description"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"></textarea>
    
                    @error('description') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Date</label>
                    <input wire:model.lazy="date" type="date"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    @error('date') <span class="text-red-500">{{ $message }}</span> @enderror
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
                    <button wire:click.prevent="store()" type="button" id="save_payslip"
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
        $(document).on('change','#employee',function (e){
            @this.set('employee_id', e.target.value);
        });

        $(document).on('change','#supplier',function (e){
            @this.set('supplier_id', e.target.value);
        });

        $(document).on('change','#customer',function (e){
            @this.set('customer_id', e.target.value);
        });
        
        $(document).ready(function() {
            window.addEventListener('load-selects', event => {
                renderEmployeeSelect();
                renderSupplierSelect();
                renderCustomerSelect();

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

                    if(@this.employee_id) {
                        var $newOption = $("<option selected='selected'></option>")
                            .val(@this.employee_id)
                            .text(@this.employeeName);
                        $("#employee").append($newOption).trigger('change');
                    }
                }

                function renderSupplierSelect()
                {   
                    $('#supplier').select2({
                        placeholder: 'Select supplier.',
                        width: "100%",
                        allowClear: true,
                        ajax: {
                            url: "{{ route('inventoryWithdrawals.suppliers') }}",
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

                    if(@this.supplier_id) {
                        var $newOption = $("<option selected='selected'></option>")
                            .val(@this.supplier_id)
                            .text(@this.supplierName);
                        $("#supplier").append($newOption).trigger('change');
                    }
                }

                function renderCustomerSelect()
                {   
                    $('#customer').select2({
                        placeholder: 'Select customer.',
                        width: "100%",
                        allowClear: true,
                        ajax: {
                            url: "{{ route('inventoryWithdrawals.customers') }}",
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

                    if(@this.customer_id) {
                        var $newOption = $("<option selected='selected'></option>")
                            .val(@this.customer_id)
                            .text(@this.customerName);
                        $("#customer").append($newOption).trigger('change');
                    }
                }
            })
        });

        window.addEventListener('reset-selected-values', event => {
            $('#employee').val(null).trigger('change');
            $('#supplier').val(null).trigger('change');
            $('#customer').val(null).trigger('change');
        });
    </script>
@endpush