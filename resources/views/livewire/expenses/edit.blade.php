<div>
    <div class="flex justify-center text-center py-5 overflow-y-auto">
        <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white mb-2">

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Supplier
                    </label>

                    <input type="text" value="{{ $selectedSupplier }}"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md" readonly>
                </div>

                @if(env('ASSETS_MODULE'))
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Asset
                        </label>

                        <input type="text" value="{{ $selectedAsset }}"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md" readonly>
                    </div>
                @endif

                <div class="mb-3">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-1">Reference</label>
                    <input type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter reference" wire:model.lazy="reference"/>
                    <small class="form-text text-muted d-block font-italic">Input the expenses reference or Receipt Number.</small>
                    @error('reference') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-1">Particulars</label>
                    <input type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter particulars" wire:model.lazy="particulars"/>
                    <small class="form-text text-muted d-block font-italic">Input the expenses particulars or description.</small>
                    @error('particulars') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <label class="block text-gray-700 text-sm font-bold mb-1">Expense date</label>
                    <input wire:model.lazy="expense_at" type="date"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    @error('expense_at') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3 flex items-center">
                    <label for="is_paid"
                        class="block text-gray-700 text-sm font-bold mb-1 mr-5">Mark as paid</label>

                    <label class="checkbox">
                        <input wire:model="is_paid" type="hidden" id="is_paid" name="is_paid" value="0">
                        <input wire:model="is_paid" type="checkbox" id="is_paid" name="is_paid" value="1">
                        <span class="mr-2"></span>
                    </label>
                    @error('is_paid') <span class="text-red-500">{{ $message }}</span>@enderror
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