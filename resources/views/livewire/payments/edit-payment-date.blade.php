<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Amortization for
                {{ Carbon\Carbon::createFromFormat('M Y', $amortization->month . ' ' . $amortization->year)->format('F Y') }}
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1" class="block text-gray-700 text-sm font-bold mb-2">
                Payment Date
            </label>

            <div wire:ignore class="input-group date">
                <input wire:model="paymentDate" id="payment-datepicker" type="text"
                    class="form-control datepicker field" name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('date')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="bg-white-50 flex justify-end mt-8">
            <span class="flex w-auto rounded-md mt-0">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 
                    text-white leading-6 font-bold hover:text-gray-700 focus:outline-none 
                    focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-auto rounded-md ml-3">
                <button wire:click.prevent="save"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                    wire:loading.attr="disabled" wire:target="save">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2"
                            role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="save">
                            Saving...
                        </span>
                    </div>
                    <span wire:loading.remove wire:target="save">
                        Save
                    </span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderPaymentDate();

        function renderPaymentDate() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "top left",
                    templates: arrows,
                    width: "150px"
                })

                $('#payment-datepicker').datepicker('setDate', @this.get('paymentDate'));
            });

            $('#payment-datepicker').on('change', function(e) {
                @this.set('paymentDate', e.target.value);
            });
        }
    })
</script>
