<div>
    <form wire:submit.prevent="save">
        @csrf

        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white mb-5">
    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>

                        <input wire:model.lazy="name" type="text" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                            placeholder="Enter reason"/>

                        @error('name') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
    
                    <div wire:ignore class="bg-white-50 flex justify-end">
                        <span class="flex w-full rounded-md mt-0 w-auto">
                            <button wire:click="closeModal()" type="button" id="close_modal"
                                class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                                Close
                            </button>
                        </span>

                        <span class="flex w-full rounded-md ml-3 w-auto">
                            <button wire:loading.remove wire:target="save" type="submit" id="save"
                                class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                                Save
                            </button>
    
                            <div wire:loading.block wire:target="save">
                                <button class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5" style="cursor: not-allowed" disabled>
                                    <i class="las la-spinner text-white"></i>
                                </button>
                            </div>
                        </span>
    
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>