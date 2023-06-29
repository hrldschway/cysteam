<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Link System Transaction
            </h3>
        </div>
    </div>

    <div class="card-body">
        @if($bankTransaction->source_id)
            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Current Linked Transaction</label>
                <input readonly value="{{ $transactionName }}" class="form-control">
            </div>
        @endif

        <div class="mb-8">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">
                {{ $bankTransaction->source_id ? 'Select New ' : '' }}
                Transaction</label>
            <div wire:ignore>
                <select wire:model.lazy="systemTransaction" id="transaction-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
            </div>
            @error('systemTransaction')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>
        @if($linkDisplay == '')
            @switch($sourceType)
                @case(App\Models\Cart::class)
                    <div class="d-flex flex-col">
                        <label for="exampleFormControlInput1"
                            class="block text-gray-700 text-sm font-bold mb-2">Details</label>
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold">From:</span>
                                <span class="text-dark-75 font-weight-bold ml-2">Account Receivables</span>
                            </div>
                        <div class="d-flex align-items-center">
                            <span class="text-dark-50 font-weight-bold">Source:</span>
                            <span class="text-dark-75 font-weight-bold ml-2">{{ class_basename($cart) }}</span>
                        </div>
                        @if($cart->si_number && !$cart->dr_number)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold">SI:</span>
                                <span class="text-dark-75 font-weight-bold ml-2">#{{ $cart->si_number }}</span>
                            </div>
                        @elseif ($cart->dr_number && !$cart->si_number)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold">DR:</span>
                                <span class="text-dark-75 font-weight-bold ml-2">#{{ $cart->dr_number }}</span>
                            </div>
                        @else
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold">Reference Number:</span>
                                <span class="text-dark-75 font-weight-bold ml-2">#{{ $cart->reference_number }}</span>
                            </div>
                        @endif
                        <div class="d-flex align-items-center">
                            <span class="text-dark-50 font-weight-bold">Amount:</span>
                            <span class="text-dark-75 font-weight-bold ml-2">@money($cart->total_sales, 'PHP')</span>
                        </div>
                    </div>
                @break
                @case(App\Models\PurchaseOrder::class)
                    <div class="d-flex flex-col">
                        <label for="exampleFormControlInput1"
                            class="block text-gray-700 text-sm font-bold mb-2">Details</label>
                        <div class="d-flex align-items-center">
                            <span class="text-dark-50 font-weight-bold">From:</span>
                            <span class="text-dark-75 font-weight-bold ml-2">Payable Transaction</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="text-dark-50 font-weight-bold">Source:</span>
                            <span class="text-dark-75 font-weight-bold ml-2">Purchase Order</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="text-dark-50 font-weight-bold">Purchase Order No.:</span>
                            <span class="text-dark-75 font-weight-bold ml-2">{{ $purchaseOrder->purchase_order_no }}</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="text-dark-50 font-weight-bold">Amount:</span>
                            <span class="text-dark-75 font-weight-bold ml-2">@money($purchaseOrder->total_amount, 'PHP')</span>
                        </div>
                    </div>
                @break
            @endswitch
        @else
            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Details</label>
                <input readonly value="{{ $linkDisplay }}" class="form-control">
            </div>
        @endif

        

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
        renderTransactionSelect();
        
        function renderTransactionSelect() {
            $('#transaction-select').select2({
                placeholder: 'Select a transaction.',
                width: "100%",
                allowClear: true,
                minimumInputLength: 3,
                ajax: {
                    url: "{{ route('bankTransactions.selectTransactions') }}",
                    data: function (params) {
                        var query = {
                            source_type: @this.employeeCommission.source_type,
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

            $('#transaction-select').on('change', function(e) {
                var data = e.target.value;
                var sourceId = data.split(' ')[0];
                var sourceType = data.split(' ')[1];
                var value = sourceId + ' ' + sourceType;
                @this.set('systemTransaction', value);
            });
        }
    });
</script>
