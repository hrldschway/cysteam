<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($purchaseQuotation->id)
                    Update
                @else
                    Create
                @endif 
                Purchase Quotation
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Supplier
            </label>

            @if ($purchaseQuotation->purchaseQuotationItems->isNotEmpty())
                <input class="form-control" readonly value="{{ $purchaseQuotation->supplier->name }}">
            @else
                <div wire:ignore class="d-flex">
                    <select wire:model.lazy="purchaseQuotation.supplier_id" id="supplier-select"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                    <a wire:click="$emit('openModal', 'supplier.form')" class="btn-sm btn-light ml-2 cursor-pointer">
                        <i class="icon-xl la la-plus"></i>
                    </a>
                </div>
            @endif

            @error('purchaseQuotation.supplier_id') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        <div class="mb-8">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Control Number</label>

            <input wire:model.lazy="purchaseQuotation.control_number" type="text" placeholder="Enter control number (OPTIONAL)"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

            @error('purchaseQuotation.control_number') <span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div class="bg-white-50 flex justify-end">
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
        renderSuppliersSelect();

        function renderSuppliersSelect() {
            $('#supplier-select').select2({
                placeholder: 'Select a supplier.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('purchaseQuotations.suppliers') }}",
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
                @this.set('purchaseQuotation.supplier_id', e.target.value);
            });

            if(@this.purchaseQuotation.supplier_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.purchaseQuotation.supplier_id)
                    .text(@this.supplierName);
                $("#supplier-select").append($newOption).trigger('change');
            }
        }
    });
</script>
