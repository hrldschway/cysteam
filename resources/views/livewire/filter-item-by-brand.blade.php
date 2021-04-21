<div class="col-md-6">
    <div class="card">
        <div class="card-body">
            <div class="row justify-content-end">
                {{-- Brand Searchable Select Filter --}}
                <div class="col-md-5">
                    <div class="form-group">
                        <div class="input-group">
                            <label class="col-form-label mr-4" for="brands">Brand:</label>
                            <div wire:ignore>
                                <select wire:model="selectedBrand" name="brands" id="brands" class="form-control text-truncate"  style="width:100% !important;">
                                    <option value=" ">All</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" key="{{ $brand->id }}">{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Brand Searchable Select Filter --}}

                {{-- Brand Searchable Select Filter --}}
                <div class="col-md-7">
                    <div class="form-group">
                        <div class="input-group text-right">
                            <label class="col-form-label mr-4" for="category">Category:</label>
                            <div wire:ignore>
                                <select wire:model="selectedCategory" name="category" id="category" class="form-control text-truncate" style="width:150px !important;">
                                    <option value=" ">All</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" key="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Brand Searchable Select Filter --}}
            </div>
            <div class="row justify-content-end">
                {{-- Item Search Filter --}}
                <div class="col-md-12">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="search" type="text" class="form-control" name="search" placeholder="Search for..." value="{{ $search }}"/>
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Item Search Filter --}}
            </div>
            <div class="row">
                @foreach ($items as $item)
                    <div class="col-md-12">
                        <div class="d-flex mb-10 item-wrapper border-bottom">
                            <input type="hidden" class="jquery-item-id" value="{{ $item->id }}" />
                            <div class="col-2 symbol symbol-50 symbol-2by3 flex-shrink-0 mr-2">
                                <div class="d-flex flex-column">
                                    <div class="symbol-label mb-3" style="background-image: url(@if($item->thumbnails()->first()) '{{ $item->thumbnails()->first()->thumbnail_url }}' @else {{ asset('images/no_image.png') }} @endif)">
                                    </div>
                                </div>
                            </div>
                            <div class="col-8 d-flex flex-column flex-grow-1 my-lg-0 m-1 pr-1 pb-5">
                                <a href="{{ route('items.show', $item->id) }}" class="text-dark-75 text-hover-primary font-size-lg">
                                    <div class="d-inline-flex flex-column">
                                        <span class="jquery-item-name">{{ $item->name }}</span>
                                    </div>
                                    @if($item->brand)
                                        <span class="label label-sm label-light-gray label-inline text-truncate text-left">
                                            {{ $item->brand->name }}
                                        </span>
                                    @endif
                                    <span class="text-gray-500 font-size-sm">{{ $item->item_code }}</span>
                                    <br>
                                </a>
                                <span class="text-muted font-weight-bold font-size-lg">
                                    <span class="text-dark-75">@money($item->vatable_price ?? 0, 'PHP')</span>
                                </span>
                                <span class="text-muted font-size-sm mb-3">
                                    Qty: <span class="item-quantity">{{ $item->inventories->sum('quantity') }}</span>
                                </span>

                                @if ($item->sizes())
                                    <select class="form-control jquery-add-size-qty jquery-add-qty" data-item-id="{{ $item->id }}" style="@if(!$cart->customer && env('DISTRIBUTOR_POS')) display: none; @endif">
                                        <option>Add quantity by sizes</option> 
                                        @foreach ($item->sizes as $size)
                                            <option value="{{ $size->id }}" data-quantity="{{ $size->quantity }}"> {{ $size->name }} ({{ $size->quantity }} qty)</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                            <div class="col-3 d-flex">
                                <a style="height:35px; @if(!$cart->customer && env('DISTRIBUTOR_POS')) display: none; @endif" href="#" class="btn btn-light-primary py-2 font-size-sm jquery-add-to-cart jquery-add-qty pull-right" data-item="{{ $item->id }}">
                                    <i class="ki ki-plus icon-xs"></i> Cart
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-center"></div>
        </div>

        @if(method_exists($items, 'links'))
            <div class="d-flex justify-content-center">
                {{ $items->links() }}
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
