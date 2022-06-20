<div>
    <form wire:submit.prevent="store">
        @csrf

        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white mb-5">
                    @if (!$employeeLoanId)
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                Employee
                            </label>
        
                            <div wire:ignore>
                                <select id="employee" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                                </select>
                            </div>
            
                            @error('employee_id') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                Employee Benefit
                            </label>
        
                            <div wire:ignore>
                                <select id="employee_benefit" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                                </select>
                            </div>
            
                            @error('employee_benefit_type_id') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
                    @else
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Employee</label>
        
                            <input type="text" value="{{ $employeeName }}" disabled
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
        
                            @error('title') <span class="text-red-500">{{ $message }}</span>@enderror
                        </div>

                        @if ($employeeBenefitName)
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Employee Benefit</label>
            
                                <input type="text" value="{{ $employeeBenefitName }}" disabled
                                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
                                @error('title') <span class="text-red-500">{{ $message }}</span>@enderror
                            </div>
                        @endif
                    @endif

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Title</label>
    
                        <input wire:model.lazy="title" type="text" placeholder="Enter Title"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                        @error('title') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Loan Amount</label>
    
                        <input wire:model.lazy="loan_amount" type="text" placeholder="Loan Enter Amount"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                        @error('loan_amount') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Contribution Amount</label>
    
                        <input wire:model.lazy="contribution_amount" type="text" placeholder="Contribution Enter Amount"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                        @error('contribution_amount') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
                </div>
    
                <div wire:ignore class="bg-white-50 flex justify-end">
                    <span class="flex w-full rounded-md mt-0 w-auto">
                        <button wire:click="closeModal()" type="button" id="close_modal"
                            class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Close
                        </button>
                    </span>

                    <span class="flex w-full rounded-md ml-3 w-auto">
                        <button wire:loading.remove wire:target="store" type="submit"
                            class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Save
                        </button>

                        <div wire:loading.block wire:target="store">
                            <button class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5" style="cursor: not-allowed" disabled>
                                <i class="las la-spinner text-white"></i>
                            </button>
                        </div>
                    </span>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $(document).on('change','#employee',function (e){
                @this.set('employee_id', e.target.value);
                $('#employee_benefit').val(null).trigger('change');
            });

            $(document).on('change','#employee_benefit',function (e){
                @this.set('employee_benefit_type_id', e.target.value);
            });
        });

        window.addEventListener('load-employee-loans-select-options', event => {
            renderEmployeeSelect();
            renderBenefitSelect();
        });

        function renderEmployeeSelect()
        {
            $('#employee').select2({
                placeholder: 'Select Employee.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('employeeLoans.employees') }}",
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

        function renderBenefitSelect()
        {
            $('#employee_benefit').select2({
                placeholder: 'Select Benefit.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('employeeLoans.employeeBenefitTypes') }}",
                    data: function (params) {
                        var query = {
                            employeeId: @this.employee_id,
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

        Livewire.on('reset-employee-loan-select-options', event => {
            $('#employee').val(null).trigger('change');
            $('#employee_benefit').val(null).trigger('change');
        });
    </script>
@endpush
