<div>
    @if ($endedTruckingItemsCount == $trucking->truckingItems->count())
        <div class="d-flex justify-content-end">
            <a href="{{ route('truckings.endingInventoryReport', $trucking->id) }}" class="btn btn-primary m-2">
                <i class="icon-xl la la-receipt"></i> Print
            </a>

            <a href="{{ route('truckings.export', $trucking->id) }}" class="btn btn-primary m-2">
                <i class="icon-xl la la-receipt"></i> Export
            </a>
        </div>
    @endif


    <div class="card card-custom mb-10">
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <!--begin: Datatable-->
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Name</span>
                                    </td>
                                    <td>
                                        {{ $trucking->name }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Details</span>
                                    </td>
                                    <td>
                                        {{ $trucking->details }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Start Date</span>
                                    </td>
                                    <td>
                                        {{ Carbon\Carbon::parse($trucking->start_at)->format('F j, Y') }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">End Date</span>
                                    </td>
                                    <td>
                                        {{ Carbon\Carbon::parse($trucking->end_at)->format('F j, Y') }}
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                        <!--end: Datatable-->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom gutter-b">
        <diV class="d-flex card-header pt-5 pl-5">
            <div class="">
                <h3 class="card-title align-items-start flex-column mb-2"> Trucking Ending Inventory</h3>
            </div>
            <div class="col-5">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search"
                                value="{{ request()->get('search') }}" placeholder="Search for..." />

                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div wire:ignore>
                <div class="input-group">
                    <select wire:model="sortBy" name="sort" id="sort" class="form-control searchable-select">
                        <option value="quantity-desc">Highest to Lowest Qty</option>
                        <option value="quantity-asc">Lowest to Highest Qty</option>
                        <option value="item-asc">Alphabetical (A-Z)</option>
                        <option value="item-desc">Alphabetical (Z-A)</option>
                        <option value="finished-desc">Finished</option>
                        <option value="finished-asc">Unfinished</option>
                    </select>
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Sort by<i class="la la-filter"></i></span>
                    </div>
                </div>
            </div>
        </diV>
        <div class="card-body p-0">
            @if ($trucking->truckingItems->isNotEmpty())
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 20%">Item</th>
                                <th class="text-center">Qty</th>
                                <th class="text-center" data-toggle="tooltip" title="Ending Inventory">EI</th>
                                <th class="text-center">Qty Sold</th>
                                <th class="text-center" data-toggle="tooltip" title="Cart Quantity Sold">CQS</th>
                                <th class="text-center">Oversold</th>
                                <th class="text-center">Cost</th>
                                <th class="text-center" data-toggle="tooltip" title="Amount of Quantity Sold">AQS</th>
                                <th class="text-center" data-toggle="tooltip" title="Amount of Cart Quantity Sold">ACQS</th>
                                <th class="text-center">Difference</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($truckingItems as $truckingItem)
                                <tr class="item-wrapper">
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ Str::upper(substr($truckingItem->item->name, 0, 3)) }}
                                                </div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-1">
                                                    <a href="{{ route('items.show', $truckingItem->item->id) }}">
                                                        {{ $truckingItem->item->name }} {{ $truckingItem->item->brand ? '(' . $truckingItem->item->brand->name . ')' : '' }}
                                                    </a>
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="align-middle">
                                        <div class="text-center">
                                            <span>{{ $truckingItem->quantity }}</span>
                                        </div>
                                    </td>

                                    <td class="align-middle font-weight-bolder d-flex-inline" id="scroll">
                                        @if ($truckingItem->is_ended != 1)
                                            @livewire('trucking.trucking-item.trucking-item-data',
                                                ['truckingItemId' => $truckingItem->id,
                                                'columnName' => 'ending_inventory',
                                                'value' => !is_null($truckingItem->ending_inventory) ? $truckingItem->ending_inventory : 0,
                                                'truckingId' => $trucking->id,
                                                'sortBy' => $sortBy,
                                                'search' => $search,
                                                'page' => request()->page],
                                              key('truckingItem-' . $truckingItem->id . '-ending_inventory'))
                                        @else
                                            <div class="text-center">
                                                <span>{{ $truckingItem->ending_inventory }}</span>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="align-middle font-weight-bolder d-flex-inline">
                                        <div class="text-center">
                                            <span>{{ $truckingItem->actual_quantity }}</span>
                                        </div>
                                    </td>

                                    <td class="align-middle font-weight-bolder d-flex-inline">
                                        <div class="text-center">
                                            {{ $truckingItem->cart_sold_quantity }}
                                        </div>
                                    </td>

                                    <td class="align-middle font-weight-bolder d-flex-inline">
                                        <div class="text-center">
                                            {{ $truckingItem->oversold }}
                                        </div>
                                    </td>

                                    <td class="align-middle font-weight-bolder d-flex-inline">
                                        <div class="text-center">
                                            @money(($truckingItem->item->purchase_price) * ($truckingItem->quantity) ?? 0, 'PHP')
                                        </div>
                                    </td>

                                    <td class="align-middle font-weight-bolder d-flex-inline">
                                        <div class="text-center">
                                            @money($truckingItem->actual_quantity * $truckingItem->item->price_with_tax ?? 0, 'PHP')
                                        </div>
                                    </td>

                                    <td class="align-middle font-weight-bolder d-flex-inline">
                                        <div class="text-center">
                                            @money($truckingItem->cart_sold_quantity * $truckingItem->item->price_with_tax ?? 0, 'PHP')
                                        </div>
                                    </td>

                                    <td class="align-middle font-weight-bolder d-flex-inline">
                                        <div class="text-center">
                                            @if ($truckingItem->difference < 0)
                                                <span class="text-danger">@money($truckingItem->difference ?? 0, 'PHP')</span>
                                            @elseif ($truckingItem->difference == 0)
                                                <span>@money($truckingItem->difference ?? 0, 'PHP')</span>
                                            @else
                                                <span class="text-success">@money($truckingItem->difference ?? 0, 'PHP')</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        @if ($truckingItem->is_ended != 1 )
                                            <input wire:click="confirm('{{ $truckingItem->id }}', '{{ request()->page }}')" type="submit" value="Save" class="btn-primary form-control flex-fill"/>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if(method_exists($truckingItems, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $truckingItems->links() }}
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
    <script>
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, end trucking!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                @this.endTrucking(event.detail.truckingItemId, event.detail.page)
            });
        });

        window.addEventListener('scroll',function() {
            localStorage.setItem('scrollPosition',window.scrollY);
        },false);

        window.addEventListener('load',function() {
            if(localStorage.getItem('scrollPosition') !== null)
            window.scrollTo(0, localStorage.getItem('scrollPosition'));
        },false);

        $('#sort').on('change', function (e) {
            @this.set('sortBy', e.target.value);
        });
    </script>
@endpush
