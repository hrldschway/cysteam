<div>
    <div class="flex justify-center text-center py-5 overflow-y-auto">
        <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white mb-5">

                <div class="mb-4">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                    <input type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter trucking name" wire:model.lazy="name"/>
                    @error('name') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-4">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-2">Details</label>
                    <input type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter trucking details" wire:model.lazy="details"/>
                    @error('details') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Start at</label>
                    <input wire:model.lazy="start_at" type="date"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    @error('start_at') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">End at</label>
                    <input wire:model.lazy="end_at" type="date"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    @error('end_at') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div wire:ignore class="bg-white-50 flex justify-end">
                    <span class="flex w-full rounded-md mt-0 w-auto">
                        <button wire:click="closeCreateModal()" type="button" id="close_modal"
                            class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Close
                        </button>
                    </span>
    
                    <span class="flex w-full rounded-md ml-3 w-auto">
                        <button wire:click.prevent="store()" type="button" id="save_schedule"
                            class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Save
                        </button>
                    </span>
                </div>

            </div>
        </div>
    </div>
</div>