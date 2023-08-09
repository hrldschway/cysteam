<div class="card card-custom gutter-b">
    <div class="card-body">
        <div class="d-flex">
            <div class="d-flex align-items-center mb-5">
                @if($model->customer)
                    @if ($model->customer->file)
                        <a href="{{ $model->customer->file->url }}" target="_blank"
                            class="img-thumbnail mr-3">
                            <img src="{{ $model->customer->file->url }}" class="rounded-sm"
                                alt="image"
                                style="
                                min-width: 43px;
                                max-width:43px;
                                min-height: 43px;
                                max-height:43px;
                                object-fit: cover;">
                        </a>
                    @else
                        <div class="symbol symbol-50 symbol-light-success mr-3">
                            <div class="symbol-label text-md">
                                {{ getNameInitials($model->customer->name) }}
                            </div>
                        </div>
                    @endif
                @endif
            </div>
            <div class="d-flex flex-col line-height-md">
                @if ($model->customer)
                    <a class="font-weight-bold text-md"
                        href="{{ route('customers.show', $model->customer->id) }}">
                        {{ $model->customer->name }}
                    </a>
                @endif
                <span class="d-block text-muted font-weight-bold mr-2 text-sm">
                    Booking #{{ $model->id }}
                </span>
                <span class="d-block text-muted text-sm whitespace-no-wrap">
                    {{ $model->created_at->format('F j, Y h:i:s A') }}
                </span>
            </div>
        </div>
        <div wire:ignore>
            <div class="d-flex flex-col">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Salesperson
                </label>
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