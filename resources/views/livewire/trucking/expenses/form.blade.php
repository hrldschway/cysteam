<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Create Expense
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Trucking
            </label>
            <input readonly value="{{ $trucking->name }}" class="form-control">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Supplier
            </label>
            <div wire:ignore class="flex items-center">
                <select id="supplier-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
            </div>
            @error('expense.supplier_id') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

    @if(config('modules.assets_module'))
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Asset
                </label>
                <div wire:ignore class="flex items-center">
                    <select wire:model.lazy="expense.asset_id" id="asset-select"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
                @error('expense.asset_id') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
        @endif

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Reference:
            </label>

            <input wire:model.lazy="expense.reference" type="text" placeholder="Enter reference"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            <small class="form-text text-muted d-block font-italic">Input the expenses reference or receipt number.</small>
            
            @error('expense.reference')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Particulars:
            </label>

            <input wire:model.lazy="expense.particulars" type="text" placeholder="Enter particulars"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            <small class="form-text text-muted d-block font-italic">Input the expenses particulars or description.</small>
            
            @error('expense.particulars')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Expense At</label>

            <div wire:ignore class="input-group date">
                <input wire:model="expense.expense_at" id="expense-datepicker" type="text" class="form-control datepicker field"
                    name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('expense.expense_at')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="d-flex mb-4">
            <label class="checkbox checkbox-square">
                <input wire:model="expense.is_paid" type="checkbox" name="Checkboxes13_1">
                <span class="mr-2"></span>Mark as paid</label>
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
        renderSuppliersSelect();
        renderAssetsSelect();
        renderExpenseAtDatepicker();

        function renderSuppliersSelect()
        {
            $('#supplier-select').select2({
                placeholder: 'Select supplier.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('expenses.suppliers') }}",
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

            $('#supplier-select').on('change', function(e) {
                @this.set('expense.supplier_id', e.target.value);
            });

            if(@this.expense.supplier_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.expense.supplier_id)
                    .text(@this.supplierName);
                $("#supplier-select").append($newOption).trigger('change');
            }
        }

        function renderAssetsSelect()
        {
            $('#asset-select').select2({
                placeholder: 'Select asset (OPTIONAL).',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('expenses.assets') }}",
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

            $('#asset-select').on('change', function(e) {
                @this.set('expense.asset_id', e.target.value);
            });

            if(@this.expense.asset_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.expense.asset_id)
                    .text(@this.assetName);
                $("#asset-select").append($newOption).trigger('change');
            }
        }

        function renderExpenseAtDatepicker() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "top left",
                    templates: arrows,
                    width: "150px",
                    autoclose: true
                });
            });

            $('#expense-datepicker').on('change', function(e) {
                @this.set('expense.expense_at', e.target.value);
            });
        }
    });
</script>