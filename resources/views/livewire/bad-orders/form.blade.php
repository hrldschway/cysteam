<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($badOrder->id)
                    Update
                @else
                    Create
                @endif 
                Bad Order
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-1">Customer</label>
            <div wire:ignore>
                <select wire:model.lazy="badOrder.customer_id" id="customer-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
            </div>
            @error('badOrder.customer_id')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-1">Date</label>

            <div wire:ignore class="input-group date">
                <input wire:model="badOrder.date" id="bad-order-date" type="text" class="form-control datepicker field"
                    name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('badOrder.date')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-8">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Reference Number:
            </label>

            <input wire:model.lazy="badOrder.reference_number" type="text" placeholder="Enter reference number (OPTIONAL)"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('badOrder.reference_number')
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
        renderCustomersSelect();
        renderDatepicker();
        
        function renderCustomersSelect() {
            $('#customer-select').select2({
                placeholder: 'Select a customer.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('bookings.customers') }}",
                    data: function (params) {
                        var query = {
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

            $('#customer-select').on('change', function(e) {
                @this.set('badOrder.customer_id', e.target.value);
            });

            if(@this.badOrder.customer_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.badOrder.customer_id)
                    .text(@this.customerName);
                $("#customer-select").append($newOption).trigger('change');
            }
        }

        function renderDatepicker() {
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
                });
            });

            $('#bad-order-date').on('change', function(e) {
                @this.set('badOrder.date', e.target.value);
            });
        }
    });
</script>
