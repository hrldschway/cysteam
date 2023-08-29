<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($assetLocation->id)
                    Update
                @else
                    Create
                @endif 
                Location
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Name:
            </label>

            <input wire:model.lazy="assetLocation.name" type="text" placeholder="Enter name"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('assetLocation.name')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Description:
            </label>

            <input wire:model.lazy="assetLocation.description" type="text" placeholder="Enter description"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('assetLocation.description')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Department
                </label>
                <div wire:ignore class="flex items-center">
                    <select id="department-select"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
                @error('assetLocation.department_id') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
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

<script>
    $(document).ready(function() {
        renderDepartmentSelect();

        function renderDepartmentSelect()
        {
            $('#department-select').select2({
                placeholder: 'Select department.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('assets.departments') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        console.log('hey: ', params);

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

            $('#department-select').on('change', function(e) {
                @this.set('assetLocation.department_id', e.target.value);
            });

            if(@this.assetLocation.department_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.assetLocation.department_id)
                    .text(@this.departmentName);
                $("#department-select").append($newOption).trigger('change');
            }
        }
    });
</script>