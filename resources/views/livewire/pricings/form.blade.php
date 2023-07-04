<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($pricing->id)
                    Update
                @else
                    Create
                @endif 
                Pricing
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Name:
            </label>

            <input wire:model.lazy="pricing.name" type="text" placeholder="Enter name" autofocus
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('pricing.name')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Description</label>
            <textarea wire:model="pricing.description"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                id="exampleFormControlInput1" placeholder="Enter description"></textarea>
            @error('pricing.description') <span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Item Discount Rate
            </label>

            <input wire:model="pricing.discount_rate" type="number" placeholder="Enter item discount rate"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('pricing.discount_rate')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="d-flex flex-col mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Use Sales Discount Rate
            </label>
            <span class="switch switch-success switch-sm">
                <label>
                    <input wire:model="pricing.is_percentage" type="checkbox" checked="checked" name="select"/>
                    <span></span>
                </label>
            </span>
        </div>

        @if($pricing->is_percentage == true)
            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Sales Discount Rate
                </label>

                <input wire:model="pricing.sales_discount" type="number" placeholder="Enter sales discount rate"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                
                @error('pricing.sales_discount')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        @else
            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Sales Fixed Discount
                </label>

                <input wire:model="pricing.fixed_discount" type="number" placeholder="Enter sales fixed discount"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                
                @error('pricing.fixed_discount')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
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
