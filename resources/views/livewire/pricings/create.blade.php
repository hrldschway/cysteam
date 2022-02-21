<div class="flex justify-center text-center py-5 overflow-y-auto">
    <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
        <div class="bg-white mb-5">
            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                <input type="text"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Name" wire:model="name">
                @error('name') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                <textarea 
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Description" wire:model="description"></textarea>
                @error('description') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Item Discount Rate</label>
                <input type="text"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Item Discount Rate" wire:model="discount_rate">
                @error('discount_rate') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Sales Discount Rate</label>
                <input type="text"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Sales Discount Rate" wire:model="sales_discount">
                @error('sales_discount') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Sales Fixed Discount</label>
                <input type="text"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Sales Fixed Discount" wire:model="fixed_discount">
                @error('fixed_discount') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label for="is_percentage"
                    class="block text-gray-700 text-sm font-bold mb-2">Use Sales Discount Rate</label>

                    <label class="checkbox">
                        <input type="hidden" id="is_percentage" name="is_percentage" value="0" 
                        wire:model="is_percentage">
                        <input type="checkbox" id="is_percentage" name="is_percentage" value="1"
                        wire:model="is_percentage">
                        <span class="mr-2"></span> Check if Yes
                    </label>
                    @error('is_percentage') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="closeCreateModal()" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>
            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="store()" type="button"
                    class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Save
                </button>
            </span>
        </div>
    </div>
</div>