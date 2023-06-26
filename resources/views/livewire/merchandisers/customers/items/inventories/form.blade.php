<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($isShortcut)
                    Update Item Inventory
                @else
                    Create Merchandiser Customer Inventory
                @endif
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Item</label>

            <input readonly value="{{ $merchandiserCustomerItem->item->name }}" class="form-control">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Stocks
            </label>

            <input wire:model.lazy="merchandiserCustomerInventory.stocks" type="text" placeholder="Enter stocks"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('merchandiserCustomerInventory.stocks')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Inventory At</label>

            <div wire:ignore class="input-group date">
                <input wire:model="merchandiserCustomerInventory.inventory_at" id="inventory-at-datepicker" type="text" class="form-control datepicker field"
                    name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('merchandiserCustomerInventory.inventory_at')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Remarks
            </label>

            <input wire:model.lazy="merchandiserCustomerInventory.remarks" type="text" placeholder="Enter remarks"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('merchandiserCustomerInventory.remarks')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-8">
            <div class="d-flex align-items-center">
                <label class="block text-gray-700 text-sm font-bold mb-0">
                    New Stocks:
                </label>
                <label class="ml-2 checkbox checkbox-square checkbox-primary">
                    <input wire:model="merchandiserCustomerInventory.is_new_stocks" type="checkbox" />
                    <span class="mr-1"></span>
                </label>
            </div>
            @error('merchandiserCustomerInventory.is_new_stocks')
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
                @if ($isShortcut)
                    <button wire:click.prevent="create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="create">
                        <div class="d-flex align-items-center">
                            <span wire:loading wire:target="create" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                            <span wire:loading wire:target="create">Updating...</span>
                        </div>
                        <span wire:loading.remove wire:target="create">Update</span>
                    </button>
                @else 
                    <button wire:click.prevent="create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="create">
                        <div class="d-flex align-items-center">
                            <span wire:loading wire:target="create" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                            <span wire:loading wire:target="create">Creating...</span>
                        </div>
                        <span wire:loading.remove wire:target="create">Create</span>
                    </button>
                @endif
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderInventoryAtDatepicker();
        renderInventoryStateSelect();

        function renderInventoryAtDatepicker() {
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
                @this.set('merchandiserCustomerInventory.inventory_at', e.target.value);
            });
        }
    });
</script>