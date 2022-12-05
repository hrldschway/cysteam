<div class="row">
    <div class="col-md-6">
        <!--begin::Card-->
        <div class="card card-custom gutter-b example example-compact">
            <div class="card-header">
                <h3 class="card-title">
                    @if ($purchaseQuotationId)
                        Edit
                    @else
                        Create
                    @endif
                    Purchase Quotation
                </h3>
            </div>

            <div class="card-body">
                <!--begin::Form-->
                <form method="POST" wire:submit.prevent="save">
                    @csrf

                    <div class="form-group row">
                        <label for="item_id" class="col-md-4 col-form-label text-md-right">
                            Supplier:
                        </label>

                        <div class="col-md-6">
                            <div wire:ignore>
                                <select id="supplier-select"
                                    class="form-control @error('selectedSupplier') is-invalid @enderror">
                                </select>
                            </div>

                            @error('selectedSupplier')
                                <span class="text-danger error" role="alert">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button wire:loading.attr="disabled" type="submit" class="btn btn-primary">
                                @if ($purchaseQuotationId)
                                    Update
                                @else
                                    Create
                                @endif
                            </button>
                        </div>
                    </div>
                </form>
                <!--end::Form-->
            </div>
        </div>
        <!--end::Card-->
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderSupplierSelect();
        });

        function renderSupplierSelect() {
            $('#supplier-select').select2({
                placeholder: 'Select supplier.',
                width: '100%',
                ajax: {
                    url: @this.suppliersRoute,
                    data: function(params) {
                        const query = {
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

            if (@this.selectedSupplier) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.selectedSupplier)
                    .text(@this.selectedSupplierText);
                $('#supplier-select').append($newOption).trigger('change');
            }

            $('#supplier-select').on('change', function(e) {
                @this.set('selectedSupplier', e.target.value);
            });
        }
    </script>
@endpush
