<div>
    <div class="flex justify-center text-center py-5 overflow-y-auto">
        <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white mb-5">

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Partners
                    </label>
                    <div wire:ignore class="flex items-center">
                        <select wire:model.lazy="partner" id="partner"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                            style="width: 100%">
                        </select>
                    </div>
                    @error('partner') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-1">
                        Claim Type
                    </label>
                    <div wire:ignore class="flex items-center">
                        <select wire:model.lazy="claim_type_id" id="claimType"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                            style="width: 90%">
                        </select>
                        <a href="{{ route('claimTypes.index') }}" target="_blank" class="btn-sm btn-light ml-2">
                            <i class="icon-xl la la-plus"></i>
                        </a>
                    </div>
                    @error('claim_type_id') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-2">Amount</label>
                    <input wire:model.lazy="amount" type="text"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                        id="exampleFormControlInput1" placeholder="Enter amount"/>
                    @error('amount') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>

                <div wire:ignore class="bg-white-50 flex justify-end">
                    <span class="flex w-full rounded-md mt-0 w-auto">
                        <button wire:click="closeCreateModal()" type="button" id="close_modal"
                            class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Close
                        </button>
                    </span>
    
                    <span class="flex w-full rounded-md ml-3 w-auto">
                        <button wire:click.prevent="store()" type="button" id="save_schedule"
                            class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Save
                        </button>
                    </span>
                </div>

            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).on('change','#partner',function (e){
            @this.set('partner', e.target.value);
        });

        $(document).ready(function() {
            window.addEventListener('load-partners', event => {
                console.log('open');
                renderPartners();

                function renderPartners()
                {
                    console.log('Jude pogi')
                    $('#partner').select2({
                        placeholder: 'Select a partner.',
                        width: "100%",
                        allowClear: true,
                        ajax: {
                            url: "{{ route('claims.getPartners') }}",
                            delay: 250,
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
                }
            })
            $('#close_modal').click(function () {
                $('#partner').val(null).trigger('change');
                console.log('close');
            });

            $('#save_schedule').click(function () {
                $('#partner').val(null).trigger('change');
                console.log('save');
            });
        });

        $(document).on('change','#claimType',function (e){
            @this.set('claim_type_id', e.target.value);
        });

        $(document).ready(function() {
            window.addEventListener('load-claim-types', event => {
                console.log('open');
                renderClaimTypes();

                function renderClaimTypes()
                {
                    console.log('Jude pogi')
                    $('#claimType').select2({
                        placeholder: 'Select a claim type.',
                        width: "100%",
                        allowClear: true,
                        ajax: {
                            url: "{{ route('claims.claimTypes') }}",
                            delay: 250,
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
                }
            })
            $('#close_modal').click(function () {
                $('#claimType').val(null).trigger('change');
                console.log('close');
            });

            $('#save_schedule').click(function () {
                $('#claimType').val(null).trigger('change');
                console.log('save');
            });
        });

        window.addEventListener('reset-selected-claim-type', event => {
            $('#claimType').val(null).trigger('change');
        })
    </script>
@endpush