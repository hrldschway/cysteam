<div>
    <form wire:submit.prevent="store">
        @csrf

        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white mb-5">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Amount</label>
    
                        <input wire:model.lazy="amount" type="text" placeholder="Enter Amount"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                        @error('amount') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Remarks</label>

                        <input wire:model.lazy="remarks" type="text" autocomplete="off" placeholder="Enter remarks"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('remarks') <span class="text-red-500">{{ $message }}</span>@enderror
                    </div>
                </div>
    
                <div wire:ignore class="bg-white-50 flex justify-end">
                    <span class="flex w-full rounded-md mt-0 w-auto">
                        <button wire:click="closeModal()" type="button" id="close_modal"
                            class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Close
                        </button>
                    </span>

                    <span class="flex w-full rounded-md ml-3 w-auto">
                        <button wire:loading.remove wire:target="store" type="submit"
                            class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Save
                        </button>

                        <div wire:loading.block wire:target="store">
                            <button class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5" style="cursor: not-allowed" disabled>
                                <i class="las la-spinner text-white"></i>
                            </button>
                        </div>
                    </span>
                </div>
            </div>
        </div>
    </form>
</div>
