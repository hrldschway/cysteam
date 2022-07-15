<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Split Inventories
            </h3>
        </div>

        <div class="card-toolbar">
            <a href="{{ route('inventories.splitInventory', $sourceInventory->id) }}" class="btn btn-primary"
                target="_blank">
                <i class="icon-xl la la-plus" text-success mr-5></i> Create Split Inventory
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    <div class="input-group">
                        <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />

                        <div class="input-group-append">
                            <button class="btn btn-sm btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 table-responsive">
                    @if ($splitInventories->isNotEmpty())
                        <!--begin: Datatable-->
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Cost</th>
                                    <th>Quantity</th>
                                    <th>Amount</th>
                                    <th>Warehouse</th>
                                    <th>Purchase Date</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($splitInventories as $splitInventory)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($splitInventory->item->thumbnails()->isNotEmpty())
                                                    <img src="{{ $splitInventory->item->thumbnails()->first()->thumbnail_url }}"
                                                        class="img-thumbnail text-center" style="height: 50px"
                                                        alt="{{ $splitInventory->item->name }} photo.">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($splitInventory->item->name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a
                                                            href="{{ route('items.show', $splitInventory->item->id) }}">{{ $splitInventory->item->name }}</a>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($splitInventory->purchase_price ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $splitInventory->quantity }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($splitInventory->amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @if ($splitInventory->warehouse()->exists())
                                                            <a href="{{ route('warehouses.show', $splitInventory->warehouse->id) }}"
                                                                target="_blank">
                                                                {{ $splitInventory->warehouse->name }}
                                                            </a>
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            @if ($splitInventory->purchase_date)
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $splitInventory->purchase_date->format('F j, Y') }}
                                                        </span>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>

                                        <td class="text-right">
                                            <div class="d-inline-flex">
                                                <a href="{{ route('inventories.edit', $splitInventory->id) }}"
                                                    class="btn btn-sm btn-clean btn-icon" target="_blank">
                                                    <i class="la la-pencil"></i>
                                                </a>
                                                <a href="{{ route('inventories.show', $splitInventory->id) }}"
                                                    class="btn btn-sm btn-clean btn-icon" target="_blank">
                                                    <i class="la la-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="text-center h1">
                            No split inventory found.
                        </div>
                    @endif

                    @if (method_exists($splitInventories, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $splitInventories->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#sort').on('change', function(e) {
            @this.set('sortBy', e.target.value);
        });

        $('#cost_filter').on('change', function(e) {
            @this.set('selectedCostFilter', e.target.value);
        });
    </script>
@endpush
