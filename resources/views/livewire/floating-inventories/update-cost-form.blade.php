<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Update Item Cost
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Reference</label>
            <div class="form-control">
                <a href="{{ route('reports.receiptDetail', $floatingInventory->cart_id) }}" target="_blank">
                    {{ $floatingInventory->cart->reference_number }}
                </a>
            </div>
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Item</label>
            <div class="form-control">
                <a href="{{ route('items.show', $floatingInventory->item_id) }}" target="_blank">
                    {{ $floatingInventory->item->name }}
                </a>
            </div>
        </div>

        @if (isset($floatingInventory) && $floatingInventory->item
            && ($floatingInventory->is_item_ingredient || $floatingInventory->is_modifier_item))
            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">
                    @if ($floatingInventory->is_item_ingredient)
                        Item Ingredient:
                    @elseif ($floatingInventory->is_modifier_item)
                        Modifier Item:
                    @endif
                </label>
                <div class="form-control">
                    <a href="{{ route('items.show', $floatingInventory->item_id) }}" target="_blank">
                        {{ $floatingInventory->item->name_with_brand }}
                    </a>
                </div>
            </div>
        @endif

        <div class="mb-8">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Cost:
            </label>

            <input wire:model.lazy="cost" type="text" placeholder="Enter cost"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('cost')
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
