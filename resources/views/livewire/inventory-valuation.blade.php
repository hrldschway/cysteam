<div class="card card-custom mb-10">
    <div class="card-header flex-wrap w-100 d-flex justify-content-between">
        <div class="card-title d-flex align-items-center">
            <h3 class="card-label">
                Inventory Valuation
            </h3>
        </div>
        <div class="card-toolbar">
            <div wire:ignore>
                <div class="input-group mr-2 d-flex justify-content-end">
                    <select wire:model="sort" name="sort" id="sort" class="form-control searchable-select">
                        <option value="All">All</option>
                        <option value="desc">Highest to Lowest</option>
                        <option value="asc">Lowest to Highest</option>
                    </select>
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit"><i class="la la-filter"></i>
                            Sort By
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-toolbar">
            <div wire:ignore>
                <div class="input-group mr-2 d-flex justify-content-end">
                    <select wire:model="marginStatus" name="marginStatus" id="marginStatus"
                        class="form-control searchable-select">
                        <option value="all">All</option>
                        <option value="zero">Zero Margin</option>
                        <option value="positive">Positive Margin</option>
                        <option value="negative">Negative Margin</option>
                    </select>
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit"><i class="la la-filter"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="card-toolbar d-flex justify-content-center align-items-center">
            <div class="form-group w-100">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />

                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    @if ($items->isNotEmpty())
                        <!--begin: Datatable-->
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>In Stock</th>
                                    <th>Average Cost</th>
                                    <th>Selling Price</th>
                                    <th>Inventory Value</th>
                                    <th>Retail Value</th>
                                    <th>Potential Profit</th>
                                    <th>Margin</th>
                                    <th></th>
                                </tr>
                            </thead>



                            <tbody>
                                @foreach ($items as $item)
                                    <tr @if ($item->margin <= 0) class="table-danger" @endif>
                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                    <a href="{{ route('items.show', $item->id) }}">
                                                        {{ $item->name }}
                                                    </a>
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                    {{ $item->in_stock }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                    @money($item->purchase_price, 'PHP')
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                    @money(($item->price_with_tax), 'PHP')
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                    @money($item->inventory_value, 'PHP')
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                    @money($item->retail_value, 'PHP')
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                    @money($item->potential_profit, 'PHP')
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">


                                                    {{ number_format($item->margin, 2) }}%
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <a href="{{ route('inventories.valuationDetails', $item->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                            </tbody>
                    @endforeach
                    </table>
                    <!--end: Datatable-->
                    @endif

                    @if (method_exists($items, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $items->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        $('#marginStatus').on('change', function(e) {
            @this.set('marginStatus', e.target.value);
        });

        $('#sort').on('change', function(e) {
            @this.set('sort', e.target.value);
        });
    </script>
@endpush
