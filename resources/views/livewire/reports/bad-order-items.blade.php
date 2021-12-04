<div class="card card-custom mb-10">
    <div class="d-flex justify-content-end mr-5">
        <a class="btn btn-primary m-2 float-right" href="
        {{ route('reports.exportBadOrderItems', 
            ['filter' => $filter, 'start' => $startDate, 'end' => $endDate, 'selectedSupplier' => $selectedSupplier]) }}">
            <i class="icon-xl la la-download"></i> Export
        </a>
    </div>
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Bad Order Items
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="col-md-12 row d-flex justify-content-center">
            <div class="col-md-6">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="selectedSupplier" name="selectedSupplier" id="selectedSupplier" class="form-control searchable-select">
                            <option value="All">All</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit"><i class="la la-filter"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Item</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            @foreach ($badOrderItems as $badOrderItem)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($badOrderItem->badOrder->customer->name, 0, 3)) }}</div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $badOrderItem->badOrder->customer->name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $badOrderItem->item->name }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $badOrderItem->quantity }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($badOrderItem->price ?? 0, 'PHP')
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $badOrderItem->amount }}
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                    @if(method_exists($badOrderItems, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $badOrderItems->links() }}
                    </div>
                @endif
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        $('#selectedSupplier').on('change', function (e) {
            @this.set('selectedSupplier', e.target.value);
        });
    </script>
@endpush