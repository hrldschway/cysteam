<div>
    <form wire:submit.prevent="store">
        @csrf

        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white mb-5">
                    @if (!$hasCashAdvance)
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
                    @endif
    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Payslip
                        </label>
    
                        <div wire:ignore>
                            <select id="payslip" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            </select>
                        </div>
        
                        @error('payslip_id') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Transaction Type
                        </label>
    
                        <div wire:ignore>
                            <select id="transaction_type" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                                <option value=""></option>
                                @foreach ($transactionTypes as $transactionType)
                                    <option value="{{ $transactionType }}">{{ $transactionType }}</option>
                                @endforeach
                            </select>
                        </div>
        
                        @error('transaction_type') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
    
                    <div class="mb-4">
                        <label for="exampleFormControlInput1"
                            class="block text-gray-700 text-sm font-bold mb-2">Amount</label>
    
                        <input wire:model.lazy="amount" type="text" placeholder="Enter Amount"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                        @error('amount') <span class="text-red-500">{{ $message }}</span>@enderror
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
                        <button wire:click="closeModal()" type="button" id="close_modal"
                            class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Close
                        </button>
                    </span>
    
                    <span class="flex w-full rounded-md ml-3 w-auto">
                        <button type="submit" id="save_cash_advance"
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
            $(document).on('change','#employee',function (e){
                @this.set('employee_id', e.target.value);
                $('#payslip').val(null).trigger('change');
            });

            $(document).on('change','#payslip',function (e){
                @this.set('payslip_id', e.target.value);
            });

            $(document).on('change','#transaction_type',function (e){
                @this.set('transaction_type', e.target.value);
            });
        });

        window.addEventListener('load-employees', event => {
            renderEmployeeSelect();
        })

        window.addEventListener('load-payslips', event => {
            renderPayslipSelect();
        });

        window.addEventListener('load-transaction-types', event => {
            renderTransactionTypeSelect();
        });

        function renderEmployeeSelect()
        {
            $('#employee').select2({
                placeholder: 'Select Employee.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('cashAdvances.employees') }}",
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

        function renderPayslipSelect()
        {
            $('#payslip').select2({
                placeholder: 'Select Payslip.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('cashAdvances.payslips') }}",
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

        function renderTransactionTypeSelect() {
            $('#transaction_type').select2({
                placeholder: 'Select Transaction Type.',
                width: "100%",
                allowClear: true,
            });
        };

        Livewire.on('reset-select-options', event => {
            $('#employee').val(null).trigger('change');
            $('#payslip').val(null).trigger('change');
            $('#transaction_type').val(null).trigger('change');
        });
    </script>
@endpush