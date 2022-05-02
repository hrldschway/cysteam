<div>
    <div class="card-toolbar">
        <div class="card-header p-4">
            <h4 class="mb-0">Add DTR</h4>
        </div>

        <form wire:submit.prevent="saveDtr">
            @csrf

            <div class="flex justify-center text-center py-5 overflow-y-auto">
                <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white mb-5">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Start</label>
        
                            <input wire:model="start_at" type="datetime-local"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                                
                            @error('start_at') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
            
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">End</label>
        
                            <input wire:model="end_at" type="datetime-local"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
        
                            @error('end_at') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>
        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Remarks</label>
        
                            <textarea wire:model="remarks" placeholder="Enter Remarks"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"></textarea>
        
                            @error('remarks') <span class="text-red-500">{{ $message }}</span>@enderror
                        </div>
        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Date</label>
        
                            <input wire:model="date_at" type="date"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
        
                            @error('date_at') <span class="text-red-500">{{ $message }}</span> @enderror
                            <br>
                            <small>The date is optional if you don't select a date the date will be today.</small>
                        </div>
                        
                    </div>
        
                    <div wire:ignore class="bg-white-50 flex justify-end">
                        <span class="flex w-full rounded-md mt-0 w-auto">
                            <button wire:click="closeAddDtrModal()" type="button" id="close_modal"
                                class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                                Close
                            </button>
                        </span>
        
                        <span class="flex w-full rounded-md ml-3 w-auto">
                            <button type="submit" id="save_dtr"
                                class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                                Save
                            </button>
                        </span>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
