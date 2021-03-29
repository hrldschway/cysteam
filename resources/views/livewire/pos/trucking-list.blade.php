<div class="card card-custom gutter-b">
    <!--begin::Header-->
    <div class="card-header border-0 pt-5 pl-5"  style="min-height:30px !important;">
        <h3 class="card-title align-items-start flex-column mb-0 p-0">
            <span class="card-label font-weight-bolder text-dark mb-0">Trucking</span>
        </h3>
    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body p-0">
        <div class="p-5">
            <div class="form-group d-flex flex-row justify-content-center">
                <select class="jquery-select2-customer col-md-10" name="trucking_id" data-placeholder="Select a trucking.">
                    @if (!$cart->trucking_id)
                        <option value=""></option>
                    @endif

                    @foreach ($truckings as $trucking)
                        <option value="{{ $trucking->id }}" @if ($trucking->id == $cart->trucking_id) selected @endif @if(session('truckingId') && session('truckingId') == $trucking->id) selected @endif >{{ $trucking->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#trucking_id').select2({
                placeholder: 'Select a brand.',
                width: 'resolve',
                allowClear: true,
                dropdownAutoWidth: true,
            });
            $('#category').select2({
                placeholder: 'Select a brand.',
                width: 'resolve',
                allowClear: true,
                dropdownAutoWidth: true,
            });
        });

        $('#brands').on('change', function (e) {
            @this.set('selectedBrand', e.target.value);
        });

        $('#category').on('change', function (e) {
            @this.set('selectedCategory', e.target.value);
        });

       
    </script>
@endpush