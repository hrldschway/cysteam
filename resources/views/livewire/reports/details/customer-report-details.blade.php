<div>
    <div class="d-flex justify-content-end mr-5">
        <a class="btn btn-primary m-2 float-right" href="
        {{ route('reports.exportCustomersReportDetails', [
                'start' => $start,
                'end' => $end,
                'supplierId' => $supplierId,
                'salesPersonId' => $salesPersonId,
                $customerId
            ]) }}">
            <i class="icon-xl la la-download"></i> Export
        </a>
    </div>

    <div class="card card-custom mb-10 mt-5">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..."/>
    
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Search</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Customer Report
                </h3>
            </div>
        </div>
    
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Items</th>
                                    <th class="text-center">Total Quantity</th>
                                    <th class="text-center">Price</th>
                                    <th class="text-center">Total Discount</th>
                                    <th class="text-center">Total Sales</th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($item->name, 0, 3)) }}
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('items.show', $item->id) }}">
                                                            {{ $item->name }}
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2 text-center">
                                                {{ round($item->total_quantity, 2) }}
                                            </span>
                                        </td>
                                        
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2 text-center">
                                                @money(round(applyTax($item->price), 2) ?? 0, 'PHP')
                                            </span>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2 text-center">
                                                @money($item->total_discount ?? 0, 'PHP')
                                            </span>
                                        </td>
                                        
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2 text-center">
                                                @money($item->total_gross_sales ?? 0, 'PHP')
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
    
                        @if(method_exists($items, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $items->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
