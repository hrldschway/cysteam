<div>
    <form wire:submit.prevent="addLoanToPayslip">
        @csrf

        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white mb-5">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Loan
                        </label>
    
                        <div wire:ignore class="d-flex">
                            <select class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                                id="employee_loan"></select>

                            <a href="{{ route('employeeLoans.index') }}" class="btn-sm btn-light ml-2" target="_blank">
                                <i class="icon-xl la la-plus"></i>
                            </a>
                        </div>
    
                        @error('cashAdvanceTransactionId')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Amount</label>

                        <input wire:model.lazy="amount" type="text" autocomplete="off" placeholder="Enter amount"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @if ($employee_loan_id)
                            <small id="loanBalance" class="form-text text-muted">
                                Loan Balance: @money($loanBalance ?? 0, 'PHP')
                            </small>
                        @endif

                        @error('amount') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
                </div>
                
                <div wire:ignore class="bg-white-50 flex justify-end">
                    <span class="flex w-full rounded-md mt-0 w-auto">
                        <button wire:click="closeLoanModal()" type="button" id="close_modal"
                            class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Close
                        </button>
                    </span>

                    <span class="flex w-full rounded-md ml-3 w-auto">
                        <button wire:loading.remove wire:target="addLoanToPayslip" type="submit"
                            class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Save
                        </button>

                        <div wire:loading.block wire:target="addLoanToPayslip">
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
            $('#employee_loan').on('change', function (e) {
                @this.set('employee_loan_id', e.target.value);
            });

            window.addEventListener('load-employee-loan-select', event => {
                renderLoanSelect();
            })
        });

        function renderLoanSelect() {
            $('#employee_loan').select2({
                placeholder: 'Select loan.',
                width: "100%",
                ajax: {
                    url: "{{ route('payslips.employeeLoans') }}",
                    data: function (params) {
                        var query = {
                            payslipId: @this.payslipId,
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

            if (@this.payslipEmployeeLoanId) {
                let $selected = $("<option selected='selected'></option>")
                    .val(@this.employee_loan_id)
                    .text(@this.selectedEmployeeLoanText);

                $("#employee_loan").append($selected).trigger('change');
            }
        };

        window.addEventListener('reset-selected-loan', event => {
            $('#employee_loan').val(null).trigger('change');
        });
    </script>
@endpush