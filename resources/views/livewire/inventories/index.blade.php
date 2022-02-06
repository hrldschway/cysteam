<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <div class="input-group">
                <input wire:model.debounce.500ms="search" type="text" class="form-control" placeholder="Search for..."/>

                <div class="input-group-append">
                    <button class="btn btn-sm btn-secondary" type="submit">Search</button>
                </div>
            </div>
        </div>
        <div class="card-toolbar">
            @if(auth()->user()->hasAnyRole(['Super Admin', 'Manager']))
                <a class="btn btn-primary mr-2" href="{{ route('inventories.export', ['selectedBrand' => $selectedBrand]) }}">
                    <i class="icon-xl la la-download"></i> Export
                </a>
            @endif

            @if (auth()->user()->hasRole('Super Admin'))
                <a class="btn btn-primary mr-2" href="{{ route('inventories.importForm') }}">
                    <i class="icon-xl la la-upload"></i> Import
                </a>
            @endif

            <a class="btn btn-primary" href="{{ route('inventories.create') }}">
                <i class="icon-xl la la-plus"></i> Create Inventory
            </a>

        </div>
    </div>
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Inventories
            </h3>
        </div>
        <div class="card-toolbar">
            <div wire:ignore>
                <div class="input-group mr-2">
                    <select wire:model="selectedBrand" name="brand" id="brand" class="form-control searchable-select">
                        <option value="All">All</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Brand<i class="la la-filter"></i></span>
                    </div>
                </div>
            </div>

            <div wire:ignore>
                <div class="input-group mr-2">
                    <select wire:model="sortBy" name="sort" id="sort" class="form-control searchable-select">
                        <option value="quantity-desc">Highest to Lowest Qty</option>
                        <option value="quantity-asc">Lowest to Highest Qty</option>
                        <option value="item-asc">Alphabetical (A-Z)</option>
                        <option value="item-desc">Alphabetical (Z-A)</option>
                    </select>
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Sort by<i class="la la-filter"></i></span>
                    </div>
                </div>
            </div>

            <div wire:ignore>
                <div class="input-group">
                    <select wire:model="selectedFilter" name="filter" id="filter" class="form-control searchable-select">
                        <option value="All">All</option>
                        <option value="zero-cost">Zero Cost</option>
                    </select>
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Filter by<i class="la la-filter"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    <!--begin: Datatable-->
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Purchase Price</th>
                                <th>Quantity</th>
                                <th>Total Value</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($inventories as $inventory)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if((method_exists($inventory->item, 'thumbnails') && $inventory->item->thumbnails()->isNotEmpty()))
                                            <img src="{{ $inventory->item->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                        @else
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    @if($inventory->item)
                                                        {{ strToUpper(substr($inventory->item->name, 0, 3)) }}
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @if($inventory->item)
                                                    <a href="{{ route('items.show', $inventory->item->id) }}">
                                                        {{ $inventory->item->name }} 
                                                    </a>
                                                @endif
                                            </span>
                                            <span class="text-sm text-muted">{{ $inventory->item->item_code }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                @php
                                                    $item = $inventory->item;
                                                    $latestItem = $item->inventories ? $item->inventories()->latest()->first() : null;
                                                @endphp
                                                @money($latestItem->purchase_price ?? 0, 'PHP')
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                {{ $inventory->quantity }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                @money($inventory->total ?? 0, 'PHP')
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <div class="d-inline-flex">
                                        @if($inventory->item)
                                        <a href="{{ route('inventories.item', $inventory->item->id) }}" class="btn btn-sm btn-clean btn-icon">
                                            <i class="la la-eye"></i>
                                        </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if(method_exists($inventories, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $inventories->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#brand').on('change', function (e) {
            @this.set('selectedBrand', e.target.value);
        });

        $('#sort').on('change', function (e) {
            @this.set('sortBy', e.target.value);
        });

        $('#filter').on('change', function (e) {
            @this.set('selectedFilter', e.target.value);
        });
    </script>
@endpush
