<div>
    <form wire:submit.prevent="store">
        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white mb-5">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>

                        <input wire:model.lazy="name" type="text" autocomplete="off" placeholder="Enter name"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('name') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Rate</label>

                        <input wire:model.lazy="rate" type="text" autocomplete="off" placeholder="Enter rate"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('rate') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-3 flex items-center">
                        <label for="is_default"
                            class="block text-gray-700 text-sm font-bold mb-1 mr-5">Mark as is_default</label>
    
                        <label class="checkbox">
                            <input wire:model="is_default" type="hidden" id="is_default" name="is_default" value="0">
                            <input wire:model="is_default" type="checkbox" id="is_default" name="is_default" value="1">
                            <span class="mr-2"></span>
                        </label>
                        @error('is_default') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
                </div>
    
                <div wire:ignore class="bg-white-50 flex justify-end">
                    <span class="flex w-full rounded-md mt-0 w-auto">
                        <button wire:click="closeCreateModal()" type="button" id="close_modal"
                            class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Close
                        </button>
                    </span>
    
                    <span class="flex w-full rounded-md ml-3 w-auto">
                        <button type="submit" id="app_discount"
                            class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Save
                        </button>
                    </span>
                </div>
            </div>
        </div>
    </form>
</div>