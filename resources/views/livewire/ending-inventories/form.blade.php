<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Create Ending Inventory
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Requested Date</label>

            <div wire:ignore class="input-group date">
                <input wire:model="endingInventory.requested_at" id="inventory-at-datepicker" type="text" class="form-control datepicker field"
                    name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            
            <small class="form-text text-muted d-block font-italic">The date range of ending inventory to be generate from the last ending inventory date to the requested date..</small>
            @error('endingInventory.requested_at')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Description
            </label>

            <input wire:model.lazy="endingInventory.description" type="text" placeholder="Enter description (OPTIONAL)"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('endingInventory.description')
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
                <button wire:click.prevent="create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="create">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="create" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="create">Creating...</span>
                    </div>
                    <span wire:loading.remove wire:target="create">Create</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderRequestedAtDatepicker();

        function renderRequestedAtDatepicker() {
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

            $('#inventory-at-datepicker').on('change', function(e) {
                @this.set('endingInventory.requested_at', e.target.value);
            });
        }
    });
</script>