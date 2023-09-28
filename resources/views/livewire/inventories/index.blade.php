<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Inventories
                </h3>
            </div>
            <div class="card-toolbar">
                @if(auth()->user()->hasAnyRole(['Super Admin', 'Manager']))
                    <a class="btn btn-sm btn-primary mr-2" href="{{ route('inventories.export', ['selectedBrand' => $selectedBrand]) }}">
                        <i class="icon-md la la-download"></i> Export
                    </a>
                @endif

                @if (auth()->user()->hasRole('Super Admin'))
                    <a class="btn btn-sm btn-primary mr-2" href="{{ route('inventories.importForm') }}">
                        <i class="icon-md la la-upload"></i> Import
                    </a>
                @endif

                <button wire:click="$emit('openModal', 'inventories.form')" class="btn btn-sm btn-primary">
                    <i class="icon-md la la-plus"></i>
                    Create Inventory
                </button>
            </div>
        </div>
        
        <div class="card-body pt-5">
            <div class="col-md-12 px-0 d-flex mb-5">
                <div class="col-md-4 pl-0">
                    <div class="w-100 d-flex align-items-center">
                        <div class="form-group mb-0" style="width: 100%">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div wire:ignore class="col-md-4">
                    <div class="input-group d-flex flex-nowrap">
                        <select wire:model.lazy="selectedBrand" id="brand-select"
                            class="form-control">
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">
                                <i class="la la-filter"></i>
                                Brand
                            </span>
                        </div>
                    </div>
                </div>
                <div wire:ignore class="col-md-4 pr-0">
                    <div class="input-group d-flex flex-nowrap">
                        <select wire:model.lazy="sortBy" id="sort-select"
                            class="form-control">
                            <option value="quantity-desc">Highest to Lowest Qty</option>
                            <option value="quantity-asc">Lowest to Highest Qty</option>
                            <option value="item-asc">Alphabetical (A-Z)</option>
                            <option value="item-desc">Alphabetical (Z-A)</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">
                                <i class="la la-filter"></i>
                                Sort
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 px-0 d-flex">
                <div wire:ignore class="col-md-4 pl-0">
                    <div class="input-group d-flex flex-nowrap">
                        <select wire:model.lazy="selectedSupplier" id="supplier-select"
                            class="form-control">
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">
                                <i class="la la-filter"></i>
                                Supplier
                            </span>
                        </div>
                    </div>
                </div>
                <div wire:ignore class="col-md-4">
                    <div class="input-group d-flex flex-nowrap">
                        <select wire:model.lazy="selectedPurchaseOrder" id="purchase-order-select"
                            class="form-control">
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">
                                <i class="la la-filter"></i>
                                Order
                            </span>
                        </div>
                    </div>
                </div>
                <div wire:ignore class="col-md-4 pr-0">
                    <div class="input-group d-flex flex-nowrap">
                        <select wire:model.lazy="selectedFilter" id="zero-cost-select"
                            class="form-control">
                            <option value="All">All</option>
                            <option value="zero-cost">Zero Cost</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">
                                <i class="la la-filter"></i>
                                Zero Cost
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div wire:loading.remove>
                    @if ($inventories->isNotEmpty())
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Cost</th>
                                    <th>Quantity</th>
                                    <th>Total Value</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($inventories as $inventory)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-40 symbol-light-success mr-3">
                                                    <div class="symbol-label text-sm">
                                                        {{ getNameInitials($inventory->item->name) }}
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-col line-height-md">
                                                    <a href="{{ route('items.show', $inventory->item->id) }}">
                                                        {{ $inventory->item->name }}
                                                    </a>
                                                    <span class="text-dark-50 text-sm">
                                                        {{ $inventory->item->item_code }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $item = $inventory->item;
                                                $latestItem = $item->inventories ? $item->inventories()->latest()->first() : null;
                                            @endphp
                                            @if($isFiltered)
                                                @money($inventory->purchase_price ?? 0, 'PHP')
                                            @else
                                                @money($inventory->average_cost ?? 0, 'PHP')
                                            @endif

                                           
                                        </td>
                                        <td>
                                            @php
                                                $number = $isFiltered ? $inventory->quantity : $inventory->total_quantity;
                                                $quantity = ($number == intval($number)) ? number_format($number, 0) : number_format($number, 3);
                                            @endphp
                                            {{ $quantity }}
                                        </td>
                                        <td>
                                            @if ($isFiltered)
                                                @money($inventory->purchase_price * $inventory->quantity, 'PHP')
                                            @else
                                                @php
                                                    $averageCost = (float) str_replace(',', '', formattedNumber($inventory->average_cost, 10)) ;
                                                    $withCostQuantity = (float) str_replace(',', '', number_format($inventory->with_cost_quantity, 10));
                                                    $totalValue = formattedNumber($averageCost * $withCostQuantity);
                                                @endphp
                                                {{ $totalValue }}
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            <div class="d-flex justify-content-end">
                                                @if($inventory->item)
                                                    <a href="{{ route('inventories.item', $inventory->item->id) }}"
                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View inventory details" data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="w-100 d-flex justify-content-center">
                            <div class="d-flex flex-col align-items-center">
                                <span class="svg-icon svg-icon-primary svg-icon-8x">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                        viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24" />
                                            <path
                                                d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z"
                                                fill="#000000" opacity="0.3" />
                                            <path
                                                d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z"
                                                fill="#000000" />
                                        </g>
                                    </svg>
                                </span>
                                @if ($search)
                                    <span class="text-lg text-dark mt-5">
                                        There are no results for
                                        <strong>"{{ $search }}"</strong>.
                                    </span>
                                @else
                                    <span class="text-lg text-dark mt-5">
                                        There are currently no inventories.
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if (method_exists($inventories, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $inventories->links() }}
                        </div>
                    @endif
                </div>

                <div wire:loading class="col-md-12 mt-8">
                    <div class="w-100 d-flex justify-content-center align-items-center">
                        <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status"
                            aria-hidden="true"></span>
                        <span class="text-dark-75 text-xl">
                            Loading...
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderBrandsSelect();
            renderSuppliersSelect();
            renderPurchaseOrdersSelect();
            renderSourceSelect();
            renderZeroCostSelect();

            function renderBrandsSelect()
            {
                $('#brand-select').select2({
                    placeholder: 'Select brand.',
                    width: '220px',
                    ajax: {
                        url: "{{ route('inventories.brands') }}",
                        data: function (params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1
                            }

                            return query;
                        },
                        processResults: function (data) {
                            return {
                                results: data.results,
                                pagination: {
                                    more: data.hasMorePages,
                                },
                            };
                        }
                    },
                });

                $('#brand-select').on('change', function(e) {
                    @this.set('selectedBrand', e.target.value);
                });
            }

            function renderSuppliersSelect()
            {
                $('#supplier-select').select2({
                    placeholder: 'Select supplier.',
                    width: '220px',
                    ajax: {
                        url: "{{ route('inventories.suppliers') }}",
                        data: function (params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1
                            }

                            return query;
                        },
                        processResults: function (data) {
                            return {
                                results: data.results,
                                pagination: {
                                    more: data.hasMorePages,
                                },
                            };
                        }
                    },
                });

                $('#supplier-select').on('change', function(e) {
                    @this.set('selectedSupplier', e.target.value);
                });
            }

            function renderPurchaseOrdersSelect()
            {
                $('#purchase-order-select').select2({
                    placeholder: 'Select purchase order.',
                    width: '220px',
                    ajax: {
                        url: "{{ route('inventories.purchaseOrders') }}",
                        data: function (params) {
                            var query = {
                                search: params.term,
                                page: params.page || 1
                            }

                            return query;
                        },
                        processResults: function (data) {
                            return {
                                results: data.results,
                                pagination: {
                                    more: data.hasMorePages,
                                },
                            };
                        }
                    },
                });

                $('#purchase-order-select').on('change', function(e) {
                    @this.set('selectedPurchaseOrder', e.target.value);
                });
            }

            function renderSourceSelect()
            {
                $('#sort-select').select2({
                    placeholder: 'Select source.',
                    width: '250px',
                    allowClear: false,
                });

                $('#sort-select').on('change', function(event) {
                    @this.set('sortBy', event.target.value);
                });
            }

            function renderZeroCostSelect()
            {
                $('#zero-cost-select').select2({
                    placeholder: 'Select source.',
                    width: '250px',
                    allowClear: false,
                });

                $('#zero-cost-select').on('change', function(event) {
                    @this.set('selectedFilter', event.target.value);
                });
            }
        });
    </script>
@endpush