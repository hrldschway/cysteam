<div>
    <div class="flex justify-center text-center py-5 overflow-y-auto">
        <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white mb-5">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Price</label>
                    <input wire:model.lazy="price" type="input" id="price" 
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md" 
                        oninput="validatePrice(this);" required autocomplete="off" >
                    <small id="price-with-tax" class="form-text text-muted d-block">
                        Price with tax: ₱ 
                        {{ $price_with_tax }}
                    </small>
                    @error('price') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="bg-white-50 flex justify-end">
                <span class="flex w-full rounded-md mt-0 w-auto">
                    <button wire:click="closePriceModal()" type="button"
                        class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                        Close
                    </button>
                </span>
                <span class="flex w-full rounded-md ml-3 w-auto">
                    <button wire:click.prevent="storePrice()" type="button"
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
        let validPrice = new RegExp(/^\d*\.?\d*$/);
        let lastValidPriceValue = $('#price').val();

        function validatePrice(element) {
            if(validPrice.test(element.value)) {
                lastValidPriceValue = element.value;
            } else {
                element.value = lastValidPriceValue;
            }

            let price = $('#price').val();
            let priceWithTax = price * "{{ getBaseValueWithTax() }}";
            $('#price-with-tax').text('Price with tax: ₱' + priceWithTax.toFixed(2));
        }
    </script>
@endpush