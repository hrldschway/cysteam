<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Attach Salesman
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Salesman</label>
            <div wire:ignore>
                <select wire:model.lazy="selectedSalesman" id="salesman" class="form-control searchable-select"></select>
            </div>
            @error('selectedSalesman')
                <span class="text-red-500">{{ $message }}</span>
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
                <button wire:click.prevent="attachSalesman()" wire:loading.attr="disabled" type="button"
                    class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Save
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderSalesmanSelect();

        $('#salesman').on('change', function(e) {
            @this.set('selectedSalesman', e.target.value);
        });
    });

    function renderSalesmanSelect() {
        $('#salesman').select2({
            placeholder: 'Select a salesman.',
            width: "100%",
            ajax: {
                url: "{{ route('bookings.salesmen') }}",
                delay: 250,
                data: function(params) {
                    var query = {
                        search: params.term,
                        page: params.page || 1
                    }

                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data.results,
                        pagination: {
                            more: data.hasMorePages,
                        },
                    };
                }
            },
        });

        var $newOption = $("<option selected='selected'></option>")
            .val("{{ $selectedSalesman }}")
            .text("{{ object_get(App\Models\User::find($selectedSalesman), 'name', null) }}");
        $("#salesman").append($newOption).trigger('change');
    }
</script>
