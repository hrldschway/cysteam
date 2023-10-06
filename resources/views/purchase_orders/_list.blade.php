<div class="card-body">
    <div class="row justify-content-end">
        <div class="w-100">
            <form action="" method="GET">
                <div class="form-group">
                    <div class="input-group">
                        <input type="text" class="form-control" name="searchPurchaseOrder"
                            value="{{ request()->searchPurchaseOrder }}" placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">
                                Search
                            </button>
                        </div>
                    </div>
                </div>
        </div>
        </form>
    </div>

    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
        <div class="row">
            <div class="col-md-12">
                <!--begin: Datatable-->
                <table
                    class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <thead>
                        <tr>
                            <th>Supplier</th>
                            <th>Purchase Order No.</th>
                            <th>Name</th>
                            <th>Total Amount</th>
                            <th>Terms</th>
                            <th>State</th>
                            <th style="width: 13%;"></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($purchaseOrders as $purchaseOrder)
                            <tr>
                                <td>
                                    @if ($purchaseOrder->supplier()->exists())
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($purchaseOrder->supplier->name, 0, 3)) }}
                                                </div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <a
                                                        href="{{ route('suppliers.show', $purchaseOrder->supplier->id) }}">
                                                        {{ $purchaseOrder->supplier->name }}
                                                    </a>
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $purchaseOrder->purchase_order_no }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $purchaseOrder->name }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($purchaseOrder->total_amount ?? 0, 'PHP')
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $purchaseOrder->terms }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">

                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $purchaseOrder->state }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('purchaseOrders.show', $purchaseOrder->id) }}"
                                        class="btn btn-sm btn-clean btn-icon">
                                        <i class="la la-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <!--end: Datatable-->

                @if (method_exists($purchaseOrders, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $purchaseOrders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
