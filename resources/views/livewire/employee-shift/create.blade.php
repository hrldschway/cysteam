<div class="flex justify-center text-center py-5 overflow-y-auto">
    <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
        <div class="bg-white mb-5">
            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Title</label>
                <input type="text"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Title" wire:model.lazy="title">
                @error('title') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>
            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Time Start</label>
                <input type="time"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Title" wire:model.lazy="time_start">
                @error('time_start') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>
            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Time End</label>
                <input type="time"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter end" wire:model.lazy="time_end">
                @error('time_end') <span class="text-red-500">{{ $message }}</span>@enderror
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