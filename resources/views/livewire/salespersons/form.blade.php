<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($salesperson->id)
                    Update
                @else
                    Create
                @endif
                Salesperson
            </h3>
        </div>
    </div>

    <div class="card-body">
        {{-- User --}}
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                User:
            </label>
            <div wire:ignore>
                <select wire:model.lazy="salesperson.user_id" name="user" id="user">
                    <option value=""></option>
                </select>
            </div>

            @error('salesperson.user_id')
                <span class="text-danger" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        {{-- User --}}

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Description:
            </label>

            <input wire:model.lazy="salesperson.description" type="text" placeholder="Enter description"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

            @error('salesperson.description')
                <span class="text-danger" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Allow salesperson to use Discount:
            </label>
            <span class="switch switch-primary">
                <label>
                    <input wire:model="salesperson.use_salesperson_discount" type="checkbox" name="select"
                        @if ($salesperson->use_salesperson_discount) checked="checked" @endif />
                    <span></span>
                </label>
            </span>
        </div>

        <div class="mb-8">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                For App Booking:
            </label>
            <span class="switch switch-primary">
                <label>
                    <input wire:model="salesperson.is_for_booking" type="checkbox" name="select"
                        @if ($salesperson->is_for_booking) checked="checked" @endif />
                    <span></span>
                </label>
            </span>
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="save"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                    wire:loading.attr="disabled" wire:target="save">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2"
                            role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="save">
                            @if ($salesperson->id)
                                Updating...
                            @else
                                Creating...
                            @endif
                        </span>
                    </div>
                    <span wire:loading.remove wire:target="save">
                        @if ($salesperson->id)
                            Update
                        @else
                            Create
                        @endif
                    </span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderUserSelect();

        $('#user').on('change', function(e) {
            @this.set('salesperson.user_id', e.target.value);
        });
    });

    function renderUserSelect() {
        $('#user').select2({
            placeholder: 'Select a user.',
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
            .val("{{ $salesperson->user_id }}")
            .text("{{ object_get(App\Models\User::find($salesperson->user_id), 'name', null) }}");
        $("#user").append($newOption).trigger('change');
    }
</script>
