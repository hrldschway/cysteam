<div>
    <form wire:submit.prevent="attachCashAdvanceTransaction">
        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div
                class="inline-block align-bottom bg-white text-left overflow-hidden 
                w-full sm:align-middle sm:max-w-lg sm:w-full bg-white mb-5">

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Cash Advance Transaction
                    </label>

                    <div wire:ignore class="d-flex">
                        <select name="cashAdvanceTransactionId" id="cash_advance_transaction_id"
                            class="form-control @error('cashAdvanceTransactionId') is-invalid @enderror"></select>
                            <a href="{{ route('cashAdvances.index') }}" class="btn-sm btn-light ml-2" target="_blank">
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
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Amount
                    </label>

                    <input
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md text-right"
                        wire:model.lazy="amount" type="text" autocomplete="off" placeholder="Enter amount">

                    @if ($cashAdvanceTransactionId)
                        <small id="remainingAmount" class="form-text text-muted">
                            To Pay Amount: @money($remainingAmount ?? 0, 'PHP')
                        </small>
                    @endif

                    @error('amount')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div wire:ignore class="bg-white-50 flex justify-end">
                    <span class="flex w-full rounded-md mt-0 w-auto">
                        <button wire:click="closeAttachCashAdvanceTransactionModal()" type="button" id="close_modal"
                            class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 
                            text-white leading-6 font-bold hover:text-gray-700 focus:outline-none 
                            focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Close
                        </button>
                    </span>

                    <span class="flex w-full rounded-md ml-3 w-auto">
                        <button type="submit"
                            class="inline-flex justify-center w-full rounded-md border-transparent text-md 
                            bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none 
                            focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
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
            $('#cash_advance_transaction_id').on('change', function(e) {
                @this.set('cashAdvanceTransactionId', e.target.value);
            });

            window.addEventListener('show-cash-advance-transaction-select', event => {
                renderCashAdvanceTransactionSelect();
            })

            Livewire.on('reset-select-options', event => {
                $('#cash_advance_transaction_id').val(null).trigger('change');
            });
        });

        function renderCashAdvanceTransactionSelect() {
            $('#cash_advance_transaction_id').html('').select2({
                placeholder: 'Select an cash advance transaction.',
                width: "100%",
                ajax: {
                    url: "{{ route('employees.cashAdvanceTransactions', [$payslip->employee_id, $payslip->id]) }}",
                    data: function(params) {
                        var query = {
                            cash_advance_transaction_id: @this.cashAdvanceTransactionId,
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

            if (@this.selectedCashAdvanceTransactionText) {
                let $selected = $("<option selected='selected'></option>")
                    .val(@this.cashAdvanceTransactionId)
                    .text(@this.selectedCashAdvanceTransactionText);

                $("#cash_advance_transaction_id").append($selected).trigger('change');
            }
        }
    </script>
@endpush
