<div class="card card-custom gutter-b">
    <!--begin::Header-->
    <div class="card-header border-0 pt-5 pl-5"  style="min-height:30px !important;">
        <h3 class="card-title align-items-start flex-column mb-0 p-0">
            <span class="card-label font-weight-bolder text-dark mb-0">Select Trucking</span>
        </h3>
    </div>
    <!--end::Header-->

    <!--begin::Body-->
    <div class="card-body p-0">
        <div wire:ignore class="p-5">
            <div class="form-group d-flex flex-row justify-content-center">
                <select id="trucking_id" class="col-md-10" name="trucking_id">
                    @if (!$model->trucking_id)
                        <option value=""></option>
                    @endif

                    @foreach ($truckings as $trucking)
                        <option value="{{ $trucking->id }}" 
                            @if ($trucking->id == $model->trucking_id) selected @endif 
                            @if(request()->truckingId && request()->truckingId == $trucking->id) selected @endif
                            >
                                Trucking ID: {{ $trucking->id }} ({{ $trucking->name }})
                        </option>
                    @endforeach
                </select>

                <a href="{{ route('truckings.create', ['from' => url()->full()]) }}" class="ml-4 btn-sm btn-light font-weight-bolder">
                    <i class="icon-xl la la-plus float-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('js/searchable-select.js') }}"></script>
    <script>
        Livewire.on('attachTrucking', message => {
            toastr.success(message);
        });

        $(document).ready(function() {
            $('#trucking_id').select2({
                placeholder: 'Select a trucking.',
                width: 'resolve',
                allowClear: true,
                dropdownAutoWidth: true,
                minimumResultsForSearch: 5,
            });
        });

        $('#trucking_id').on('change', function (e) {
            @this.set('truckingId', e.target.value);
        });
    </script>
@endpush