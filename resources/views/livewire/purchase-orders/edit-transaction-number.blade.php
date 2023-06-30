<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Update Transaction Number
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-5">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Transaction Number Type:
            </label>

            <select wire:model="transactionNumberType" id="transaction-number-type" class="form-control">
                <option value="">Select transaction type</option>
                @foreach ($transactionNumberTypes as $iteratedTransactionNumberType)
                    <option value="{{ $iteratedTransactionNumberType }}">
                        {{ $iteratedTransactionNumberType }}
                    </option>
                @endforeach
            </select>

            @error('transactionNumberType')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-5">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Transaction Number:
            </label>

            <input wire:model.lazy="transactionNumber" type="text" placeholder="Enter transaction number."
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

            @error('transactionNumber')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-5">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Transaction Date:
            </label>

            <input wire:model.lazy="transactionDate" type="date"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                id="transaction-date" placeholder="Select Date">

            @error('transactionDate')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 
                    py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none 
                    focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="save()" wire:loading.attr="disabled" type="button"
                    class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Save
                </button>
            </span>
        </div>
    </div>
</div>
