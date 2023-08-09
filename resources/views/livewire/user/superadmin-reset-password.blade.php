<div>
    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Super Admin Reset Password
                </h3>
            </div>
        </div>
    
        <div class="card-body">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    New Password:
                </label>

                <input wire:model.lazy="new_password" type="password" placeholder="Enter new password"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                @error('new_password')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Confirm New Password:
                </label>

                <input wire:model.lazy="new_password_confirmation" type="password" placeholder="Confirm new password"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                @error('new_password_confirmation')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="bg-white-50 flex justify-end mt-8">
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
</div>
