<div class="card card-custom gutter-b">
    <div class="card-header border-0 pt-5 pl-5"  style="min-height:30px !important;">
        <h3 class="card-title align-items-start flex-column mb-0 p-0">
            <span class="card-label font-weight-bolder text-dark mb-0">Salesperson</span>
        </h3>
    </div>
    <div class="card-body">
        <div wire:ignore>
            <div class="d-flex flex-col">
                <div class="d-flex align-items-center">
                    <select id="salesperson_id" class="form-control" name="salesperson_id">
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
    
                    <a href="{{ route('salespersons.index') }}" class="btn-sm btn-light ml-3" target="_blank">
                        <i class="icon-xl la la-plus"></i>
                    </a>
                </div>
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