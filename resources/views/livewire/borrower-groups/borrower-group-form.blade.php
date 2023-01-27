<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($borrowerGroupId)
                    Edit
                @else
                    Add
                @endif Borrower Group
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="bg-white mb-5">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Title
                </label>
                <input wire:model.lazy="borrowerGroup.title" type="text"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                @error('borrowerGroup.title')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="saveBorrowerGroup()" type="button"
                    class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Save
                </button>
            </span>
        </div>
    </div>
</div>
