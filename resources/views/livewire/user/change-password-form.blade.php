<div>
    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Change Password
                </h3>
            </div>
        </div>
    
        <div class="card-body">
        
        @if(!$isCorrectPassword)
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Old Password:
                </label>

                <input wire:model.lazy="old_password" type="password" placeholder="Enter old password"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                @error('old_password')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        @else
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
        @endif
    
            <div class="bg-white-50 flex justify-end">
                <span class="flex w-full rounded-md mt-0 w-auto mr-3">
                    <button wire:click="$emit('closeModal')" type="button"
                        class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                        Close
                    </button>
                </span>
                @if(!$isCorrectPassword)
                    <span class="flex w-full rounded-md w-auto">
                        <button wire:click.prevent="confirmPassword()" wire:loading.attr="disabled" type="button"
                            class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Confirm
                        </button>
                    </span>
                @else
                    <span class="flex w-full rounded-md w-auto">
                        <button wire:click.prevent="saveNewPassword()" wire:loading.attr="disabled" type="button"
                            class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Save
                        </button>
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>
