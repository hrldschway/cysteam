<div class="card card-custom gutter-b">
    <div class="card-header border-0 pt-5 pl-5"  style="min-height:30px !important;">
        <h3 class="card-title align-items-start flex-column mb-0 p-0">
            <span class="card-label font-weight-bolder text-dark mb-0">Shipping Method</span>
        </h3>
    </div>
    
    <div class="card-body p-0">
        <div wire:ignore class="p-5">
            <div class="form-group d-flex flex-row justify-content-center">
                <select wire:model="shipping_method" id="shipping-method-select" class="form-control searchable-select col-md-10">
                    <option value=""></option>
                    @foreach ($shippingTypes as $shippingType)
                        <option value="{{ $shippingType }}">
                            {{ $shippingType }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderShippingTypesSelect();

            function renderShippingTypesSelect() {
                $('#shipping-method-select').select2({
                    placeholder: 'Select shipping method.',
                    width: "100%",
                });

                $('#shipping-method-select').on('change', function(e) {
                    @this.set('shipping_method', e.target.value);
                });
            }
        });

        Livewire.on('attachShippingMethod', message => {
            toastr.success(message);
        });
    </script>
@endpush