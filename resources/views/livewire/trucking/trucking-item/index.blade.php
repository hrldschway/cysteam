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
                <h3 class="card-title align-items-start flex-column mb-2">
                    Trucking Ending Inventory
                </h3>
            </div>
            <div class="col-5">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
            <div wire:ignore>
                <div class="input-group">
                    <div wire:ignore>
                        <select wire:model="sortBy" name="sort" id="sort"
                            class="form-control searchable-select">
                            <option value="quantity-desc">Highest to Lowest Qty</option>
                            <option value="quantity-asc">Lowest to Highest Qty</option>
                            <option value="item-asc">Alphabetical (A-Z)</option>
                            <option value="item-desc">Alphabetical (Z-A)</option>
                            <option value="finished-desc">Finished</option>
                            <option value="finished-asc">Unfinished</option>
                        </select>
                    </div>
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
                                <th class="text-center" data-toggle="tooltip" title="Amount of Cart Quantity Sold">ACQS
                                </th>
                                <th class="text-center">Difference</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($truckingItems as $truckingItem)
                                @livewire('trucking.trucking-item.form', ['truckingItemId' => $truckingItem->id], key('trucking-item-form-' . $truckingItem->id))
                            @endforeach
                        </tbody>
                    </table>
                    @if (method_exists($truckingItems, 'links'))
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
        window.addEventListener('scroll', function() {
            localStorage.setItem('scrollPosition', window.scrollY);
        }, false);

        window.addEventListener('load', function() {
            if (localStorage.getItem('scrollPosition') !== null)
                window.scrollTo(0, localStorage.getItem('scrollPosition'));
        }, false);

        $('#sort').on('change', function(e) {
            console.log('selected sort: ', e.target.value);
            @this.set('sortBy', e.target.value);
        });
    </script>
@endpush
