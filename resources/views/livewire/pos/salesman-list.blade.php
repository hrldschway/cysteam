<div class="card card-custom gutter-b">
    <!--begin::Header-->
    <div class="card-header border-0 pt-5 pl-5"  style="min-height:30px !important;">
        <h3 class="card-title align-items-start flex-column mb-0 p-0">
            <span class="card-label font-weight-bolder text-dark mb-0">Salesman</span>
        </h3>
    </div>
    <!--end::Header-->

    <!--begin::Body-->
    <div class="card-body p-0">
        <div wire:ignore class="p-5">
            <div class="form-group d-flex flex-row justify-content-center">
                <select id="salesperson_id" class="col-md-10" name="salesperson_id">
                    @if (!$model->salesperson_id)
                        <option value=""></option>
                    @endif

                    @foreach ($salespersons as $salesperson)
                        <option value="{{ $salesperson->id }}" 
                            @if ($salesperson->id == $model->salesperson_id) selected @endif 
                            @if(request()->salespersonId && request()->salespersonId == $salesperson->id) selected @endif
                            >
                                {{ $salesperson->user->name }}
                        </option>
                    @endforeach
                </select>

                <a href="{{ route('users.index') }}" class="btn-sm btn-light" target="_blank">
                    <i class="icon-xl la la-plus"></i>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('js/searchable-select.js') }}"></script>
    <script>
        Livewire.on('attachSalesman', message => {
            toastr.success(message);
        });

        $(document).ready(function() {
            $('#salesperson_id').select2({
                placeholder: 'Select salesman.',
                width: 'resolve',
                allowClear: true,
                dropdownAutoWidth: true,
                minimumResultsForSearch: 5,
            });
        });

        $('#salesperson_id').on('change', function (e) {
            @this.set('salespersonId', e.target.value);
        });
    </script>
@endpush