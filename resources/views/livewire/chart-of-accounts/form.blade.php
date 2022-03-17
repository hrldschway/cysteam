<div>
    <div class="flex justify-center text-center overflow-y-auto">
        <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white mb-2">

                <div class="mb-3">
                    <span class="block text-gray-700 text-sm font-bold mb-1">Account Type</span>
                    <input wire:model.lazy="account_type" type="text" autocomplete="off"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        placeholder="Account Type"/>
                    @error('account_type') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <span class="block text-gray-700 text-sm font-bold mb-1">FS Classification</span>
                    <input wire:model.lazy="financial_statement_classification" type="text" autocomplete="off"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        placeholder="Financial Statement Classification"/>
                    @error('financial_statement_classification') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <span class="block text-gray-700 text-sm font-bold mb-1">FS Classification</span>
                    <input wire:model.lazy="financial_statement_classification" type="text" autocomplete="off"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        placeholder="Financial Statement Classification"/>
                    @error('financial_statement_classification') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <span class="block text-gray-700 text-sm font-bold mb-1">Notes Classification</span>
                    <input type="text" autocomplete="off"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        placeholder="Notes Classification" wire:model.lazy="notes_classification"/>
                    @error('notes_classification') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <span class="block text-gray-700 text-sm font-bold mb-1">Account Number</span>
                    <input wire:model.lazy="account_number" type="text" autocomplete="off"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        placeholder="Account Number"/>
                    @error('account_number') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <span class="block text-gray-700 text-sm font-bold mb-1">
                        Module
                    </span>
                    <div wire:ignore class="flex items-center">
                        <select wire:model.lazy="module" id="module"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                            style="width: 100%">
                            <option value=""></option>
                            @foreach ($modules as $module)
                                <option value="{{ $module }}">{{ ucwords($module) }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('module') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
                
                <div class="mb-3">
                    <span class="block text-gray-700 text-sm font-bold mb-1">Description</span>
                    <input wire:model.lazy="name" type="text" autocomplete="off"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        placeholder="Account Number"/>
                    @error('name') <span class="text-red-500">{{ $message }}</span>@enderror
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

@push('scripts')
    <script>
        $(document).ready(function() {
            renderModulesSelect();

            function renderModulesSelect() {
                $('#module').select2({
                    placeholder: 'Select module.',
                    width: '100%',
                    allowClear: true,
                    dropdownAutoWidth: false,
                });
            }

            $('#module').on('change', function(e) {
                @this.set('module', e.target.value);
            });
        });
        window.addEventListener('reset-selected-module', event => {
            $('#module').val(null).trigger('change');
        })
    </script>
@endpush