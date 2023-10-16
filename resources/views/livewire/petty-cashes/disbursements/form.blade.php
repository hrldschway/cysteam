<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                {{ $pettyCashDisbursement->id ? 'Update' : 'Create' }} 
                Petty Cash Disbursement
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Petty Cash
            </label>

            <input readonly class="form-control" value="{{ $pettyCash->purpose }}">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Supplier
            </label>

            <div wire:ignore class="d-flex">
                <select wire:model.lazy="pettyCashDisbursement.supplier_id" id="supplier-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
                <a wire:click="$emit('openModal', 'supplier.form')" class="btn-sm btn-light ml-2 cursor-pointer">
                    <i class="icon-xl la la-plus"></i>
                </a>
            </div>

            @error('pettyCashDisbursement.supplier_id') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Account Title
            </label>

            <div wire:ignore class="d-flex">
                <select wire:model.lazy="pettyCashDisbursement.account_title_id" id="account-title-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    <option value=""></option>
                    @foreach ($accountTitles as $accountTitle)
                        <option value="{{ $accountTitle->id }}">
                            {{ $accountTitle->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            @error('pettyCashDisbursement.account_title_id') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Amount</label>
            <input wire:model.lazy="pettyCashDisbursement.amount" type="text" placeholder="Enter amount"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                <small class="form-text text-muted d-block font-italic">Remaining petty cash amount @money($pettyCash->remaining_amount, 'PHP')</small>
            @error('pettyCashDisbursement.amount') <span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Particulars</label>
            <input wire:model.lazy="pettyCashDisbursement.particulars" type="text" placeholder="Enter particulars"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                <small class="form-text text-muted d-block font-italic">Input the petty cash disbursement particulars or description</small>
            @error('pettyCashDisbursement.particulars') <span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div class="mb-8">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Reference</label>
            <input wire:model.lazy="pettyCashDisbursement.reference" type="text" placeholder="Enter reference"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                
            @error('pettyCashDisbursement.reference') <span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                @if($this->pettyCashDisbursement->id)
                    <button wire:click.prevent="save('update')" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="save">
                        <div class="d-flex align-items-center">
                            <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                            <span wire:loading wire:target="save">Updating...</span>
                        </div>
                        <span wire:loading.remove wire:target="save">Update</span>
                    </button>
                @else
                    <button wire:click.prevent="save('create')" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="save">
                        <div class="d-flex align-items-center">
                            <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                            <span wire:loading wire:target="save">Creating...</span>
                        </div>
                        <span wire:loading.remove wire:target="save">Create</span>
                    </button>
                @endif
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderSuppliersSelect();
        renderAccountTitlesSelect();

        function renderSuppliersSelect() {
            $('#supplier-select').select2({
                placeholder: 'Select a supplier.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('expenses.suppliers') }}",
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

            $('#supplier-select').on('change', function(e) {
                @this.set('pettyCashDisbursement.supplier_id', e.target.value);
            });

            if(@this.pettyCashDisbursement.supplier_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.pettyCashDisbursement.supplier_id)
                    .text(@this.supplierName);
                $("#supplier-select").append($newOption).trigger('change');
            }
        }

        function renderAccountTitlesSelect() {
            $('#account-title-select').select2({
                placeholder: 'Select an account title.',
                width: "100%",
                allowClear: true,
            });

            $('#account-title-select').on('change', function(e) {
                @this.set('pettyCashDisbursement.account_title_id', e.target.value);
            });
        }
    });
</script>
