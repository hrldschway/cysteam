<div class="card card-custom">
    <div class="card-body pt-0">
        <div class="bg-white mb-5">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Borrower
                </label>
                <div wire:ignore class="flex items-center">
                    <select wire:model.lazy="customer_id" id="borrower"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
                @error('customer_id') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="closeModal" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="attachBorrower()" type="button"
                    class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Save
                </button>
            </span>
        </div>
    </div>
</div>


@push('scripts')
<script>
    $(document).on('change','#borrower',function (e){
        @this.set('customer_id', e.target.value);
    });

    $(document).ready(function() {
        window.addEventListener('load-borrowers', event => {
            console.log('open');
            renderBorrowerSelect();
            renderWorkingStatus();

            function renderBorrowerSelect()
            {
                $('#borrower').select2({
                    placeholder: 'Select Borrower.',
                    width: "100%",
                    allowClear: true,
                    ajax: {
                        url: "{{ route('borrowers.borrowers') }}",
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

                if(@this.customer_id) {
                    var $newOption = $("<option selected='selected'></option>")
                        .val(@this.customer_id)
                        .text(@this.selectedBorrower);
                    $("#borrower").append($newOption).trigger('change');
                }
            }
        })
        window.addEventListener('reset-selected-borrower', event => {
            $('#borrower').val(null).trigger('change');
        });
    });
</script>
@endpush
