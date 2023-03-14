<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($borrower->id)
                    Update
                @else
                    Create
                @endif 
                Borrower
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Customer
            </label>
            <div wire:ignore class="flex items-center">
                @if($borrower->id)
                    <input wire:model.lazy="customer_id" id="customer-input" type="hidden">
                    <input value="{{ $borrower->name }}" readonly
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                @else
                    <select wire:model.lazy="customer_id" id="customer"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        style="width: 90%">
                    </select>
                    <a href="{{ route('customers.create') }}" target="_blank" class="btn-sm btn-light ml-2">
                        <i class="icon-xl la la-plus"></i>
                    </a>
                @endif
            </div>
            @error('customer_id') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        @if(!$this->borrower->id)
            <div class="mb-4">
                <label for="borrower_prefix_type" class="block text-gray-700 text-sm font-bold mb-2">
                    Customer Number Prefix:
                </label>
                <div class="radio-inline">
                    @foreach ($borrowerPrefixTypes as $borrowerPrefixType)
                        <label for="{{ $borrowerPrefixType }}" class="radio mr-5">
                            <input wire:model="prefix_type" type="radio" name="prefix"
                                id="{{ $borrowerPrefixType }}" value="{{ $borrowerPrefixType }}"/>
                            <span></span>
                            {{ $borrowerPrefixType }}
                        </label>
                    @endforeach
                </div>
                
                <div class="col-md-6 offset-md-4">
                    @error('prefix_type')
                        <span class="text-red-500">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        @endif

        

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Working Status
            </label>

            <div wire:ignore>
                <select wire:model="borrower.working_status" id="working_status"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    <option value=""></option>
                    @foreach ($workingStatuses as $workingStatus)
                        <option value="{{ $workingStatus }}">
                            {{ str_replace('_', ' ', App\Enums\WorkingStatus::getKey($workingStatus)) }} -
                            ({{ ucwords($workingStatus) }})
                        </option>
                    @endforeach
                </select>
            </div>

            @error('borrower.working_status') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Description</label>
            <textarea class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                id="exampleFormControlInput1" placeholder="Enter Description" wire:model.lazy="borrower.description"></textarea>
            @error('borrower.description') <span class="text-red-500">{{ $message }}</span>@enderror
        </div>
        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="saveBorrower" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="saveBorrower">
                    <span wire:loading wire:target="saveBorrower" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span wire:loading.remove wire:target="saveBorrower">Save</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderCustomerSelect();
        renderWorkingStatus();

        function renderWorkingStatus() {
            $('#working_status').select2({
                placeholder: 'Select Working Status.',
                width: '100%',
                allowClear: true,
                dropdownAutoWidth: false,
            });

            $('#working_status').on('change', function(e) {
                @this.set('borrower.working_status', e.target.value);
            });
        }

        function renderCustomerSelect()
        {
            $('#customer').select2({
                placeholder: 'Select Customer.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('borrowers.customers') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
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
            
            $('#customer').on('change', function(e) {
                @this.set('customer_id', e.target.value);
            });
        }
    })
</script>
