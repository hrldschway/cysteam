<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Create Deduction
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Deduction Type</label>
            <div wire:ignore class="d-flex">
                <select wire:model.lazy="deduction.deduction_type_id" id="deduction-type-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
                <a wire:click="$emit('openModal', 'deduction.deduction-types.form')" class="btn-sm btn-light ml-2 cursor-pointer">
                    <i class="icon-xl la la-plus"></i>
                </a>
            </div>
            @error('deduction.deduction_type_id')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Amount
            </label>

            <input wire:model.lazy="deduction.amount" type="text" placeholder="Enter amount"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('deduction.amount')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-8">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Description
            </label>

            <input wire:model.lazy="deduction.description" type="text" placeholder="Enter description (OPTIONAL)"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('deduction.description')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="create">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="create" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="create">Creating...</span>
                    </div>
                    <span wire:loading.remove wire:target="create">Create</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderDeductionTypesSelect();

        function renderDeductionTypesSelect() {
            $('#deduction-type-select').select2({
                placeholder: 'Select a deduction type.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('deductions.selectDeductionTypes') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1,
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            $('#deduction-type-select').on('change', function(e) {
                @this.set('deduction.deduction_type_id', e.target.value);
            });
        }
    });
</script>
