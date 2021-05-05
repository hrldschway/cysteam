<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Warehouse Bad Stocks
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer d-flex flex-col">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <thead>
                            <th>Item</th>
                            <th class="text-center">Quantity</th>
                        </thead>
                        <tbody>
                            @foreach ($badStocks as $badStock)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($badStock->name, 0, 3)) }}
                                                </div>
                                            </div>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $badStock->name }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td  class="text-center">
                                    {{ round($badStock->quantity, 2) }} 
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if(method_exists($badStocks, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $badStocks->links() }}
                    </div>
                    @endif 
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>