<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Updated Total Gross {{ $term }}
            </h3>
        </div>
    </div>

    <div class="card-body">
        
        <div class="mb-8">
            <span class="text-2xl font-weight-bolder">
                @money($updatedTotalGrossSales, 'PHP')
            </span>
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>
        </div>
    </div>
</div>
