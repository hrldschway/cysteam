<div>
    <div class="card-title">
        <div class="card-header p-4">
            <h4 class="mb-0">Add Receipt</h4>
        </div>

        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white mb-5">

                    <div class="mb-3">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            Receipt Type
                        </label>
                        <div wire:ignore class="flex items-center">
                            <select wire:model.lazy="receipt_type" id="payment-receipt-type"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                                style="width: 100%">
                                <option value=""></option>
                                @foreach ($paymentReceiptTypes as $paymentReceiptType)
                                    <option value="{{ $paymentReceiptType }}">{{ $paymentReceiptType }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('receipt_type') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            Receipt Number:
                        </label>

                        <div class="input-group date">
                            <input wire:model.lazy="receipt_number" type="text"
                                class="form-control" name="receipt_number"
                                placeholder="Enter receipt number" />
                        </div>

                        @error('receipt_number')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    
                </div>
                <div class="bg-white-50 flex justify-end">
                    <span class="flex w-full rounded-md mt-0 w-auto">
                        <button wire:click="closeReceiptModal" type="button"
                            class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Close
                        </button>
                    </span>

                    <span class="flex w-full rounded-md ml-3 w-auto">
                        <button wire:click.prevent="saveReceipt" wire:loading.remove wire:target="saveReceipt" type="button"
                            class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Save
                        </button>

                        <div wire:loading wire:target="saveReceipt">
                            <button class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5" style="cursor: not-allowed" disabled>
                                <i class="las la-spinner text-white"></i>
                            </button>
                        </div>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    $(document).ready(function() {
        renderReceiptTypeSelect();
    });

    function renderReceiptTypeSelect() {
        $('#payment-receipt-type').select2({
            placeholder: 'Select a receipt type.',
            width: "100%"
        });

        $('#payment-receipt-type').on('change', function(e) {
            @this.set('receipt_type', e.target.value);
        });
    }
</script>