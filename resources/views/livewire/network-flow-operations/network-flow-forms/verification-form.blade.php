<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Match Point Verification
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Bank Transaction
                </label>
                <div wire:ignore class="flex items-center">
                    <select wire:model.lazy="bankTransactionId" id="bank-transaction-select"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
                @error('bankTransactionId') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="bg-white-50 flex justify-end mt-8">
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
        renderBankTransactionsSelect();

        function renderBankTransactionsSelect()
        {
            $('#bank-transaction-select').select2({
                placeholder: 'Select bank transaction.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('networkFlowOperations.bankTransactions') }}",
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

            $('#bank-transaction-select').on('change', function(e) {
                @this.set('bankTransactionId', e.target.value);
            });
        }
    });
</script>