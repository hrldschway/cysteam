<div class="col-md-7">
    <div class="card">
        <div class="card-body">
            <div class="row justify-content-end">
                {{-- Brand Searchable Select Filter --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="input-group">
                            <label class="col-form-label mr-4" for="brands">Brand:</label>
                            <div wire:ignore>
                                <select wire:model="selectedBrand" name="brands" id="brands" class="form-control">
                                    <option></option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" key="{{ $brand->id }}">{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Brand Searchable Select Filter --}}

                {{-- Medicine Search Filter --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="search" type="text" class="form-control" name="search" placeholder="Search for..." value="{{ $search }}"/>
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Medicine Search Filter --}}
            </div>

            <div class="row">
                @foreach ($medicines as $medicine)
                    <div class="col-md-4">
                        <div class="d-flex mb-10 medicine-wrapper">
                            <input type="hidden" class="jquery-medicine-id" value="{{ $medicine->id }}" />
                            <div class="symbol symbol-50 symbol-2by3 flex-shrink-0 mr-2">
                                <div class="d-flex flex-column">
                                    <div class="symbol-label mb-3" style="background-image: url(@if($medicine->thumbnails()->first()) '{{ Storage::url($medicine->thumbnails()->first()->id . '/conversions/thumbnail/' . $medicine->thumbnails()->first()->file_name) }}' @else {{ asset('images/no_image.png') }} @endif)">
                                    </div>
                                    <a href="#" class="btn btn-light-primary py-2 font-size-sm jquery-add-to-cart" data-medicine="{{ $medicine->id }}"><i class="ki ki-plus icon-xs"></i> Cart</a>
                                </div>
                            </div>
                            <div class="d-flex flex-column flex-grow-1 my-lg-0 m-1 pr-1">
                                <a href="{{ route('medicines.show', [$medicine->id]) }}" class="text-dark-75 text-hover-primary font-size-lg">
                                    <div class="d-inline-flex flex-column">
                                        <span>{{ $medicine->name }}</span>
                                        @if($medicine->brand)
                                            <span class="label label-sm label-light-success label-inline text-truncate">
                                                {{ $medicine->brand->name }}
                                            </span>
                                        @endif
                                    </div>
                                </a>
                                <span class="text-muted font-weight-bold font-size-lg">
                                    <span class="text-dark-75">@money(($medicine->item_price + ($medicine->item_price * 0.12)) ?? 0, 'PHP')</span>
                                </span>
                                <span class="text-muted font-size-sm mb-3">
                                    Qty: {{ $medicine->inventories->sum('quantity') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-center"></div>
        </div>

        @if(method_exists($medicines, 'links'))
            <div class="d-flex justify-content-center">
                {{ $medicines->links() }}
            </div>
        @endif
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#brands').select2({
                placeholder: 'Select a brand.',
                width: 'resolve',
                allowClear: true,
                dropdownAutoWidth: true,
            });
        });

        $('#brands').on('change', function (e) {
            @this.set('selectedBrand', e.target.value);
        });

        document.addEventListener("livewire:load", function (event) {
            window.livewire.hook('afterDomUpdate', () => {
                $('#brands').select2({
                    placeholder: 'Select a brand.',
                    width: 'resolve',
                    allowClear: true,
                    dropdownAutoWidth: true,
                });
            });
        });
    </script>
@endpush
