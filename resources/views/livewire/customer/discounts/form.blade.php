<div>
    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    @if ($customerDiscount->id)
                        Update
                    @else
                        Add
                    @endif 
                    Customer Discount
                </h3>
            </div>
        </div>
    
        <div class="card-body">
            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Discount:
                </label>
    
                <input wire:model.lazy="customerDiscount.discount" type="number" placeholder="Enter discount"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                @error('customerDiscount.discount')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
    
            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Is Percentage</label>
                <span class="switch switch-success switch-sm">
                    <label>
                        <input wire:model="customerDiscount.is_percentage" type="checkbox" checked="checked" name="select"/>
                        <span></span>
                    </label>
                </span>
            </div>
    
            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Notes</label>
                <textarea wire:model.lazy="customerDiscount.notes" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter notes"></textarea>
                @error('customerDiscount.notes') <span class="text-red-500">{{ $message }}</span>@enderror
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
</div>
