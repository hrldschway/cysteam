<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Update Item Price
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-8">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Price:
            </label>

            <input wire:model.lazy="price" type="input" id="default-price" 
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md" 
                oninput="validatePrice(this);" required autocomplete="off" >
            <small id="price-with-tax" class="form-text text-muted d-block">
                Price with tax: ₱ 
                {{ $price_with_tax }}
            </small>
            
            @error('price')
                <span class="text-red-500">
                    {{ $message }}
                </span>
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
                <button wire:click.prevent="update" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="update">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="update" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="update">Updating...</span>
                    </div>
                    <span wire:loading.remove wire:target="update">Update</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        let validPrice = new RegExp(/^\d*\.?\d*$/);
        let lastValidPriceValue = $('#default-price').val();

        window.validatePrice = function(element) {
            if (validPrice.test(element.value)) {
                lastValidPriceValue = element.value;
            } else {
                element.value = lastValidPriceValue;
            }

            let price = $('#default-price').val();
            let priceWithTax = price * "{{ getBaseValueWithTax() }}";
            $('#price-with-tax').text('Price with tax: ₱' + priceWithTax.toFixed(2));
        }
    });
</script>