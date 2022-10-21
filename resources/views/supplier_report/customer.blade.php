<div>
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Customer Sales Report
                </h3>
            </div>

            <div class="d-flex justify-content-end">
                <a class="btn btn-primary m-auto float-right" href="
                {{ route('supplierReports.exportCustomerSalesReport', 
                    ['start'=> request()->input('start') , 'end'=> request()->input('end') ]) }}">
                    <i class="icon-xl la la-download"></i> Export
                </a>
            </div>
        </div>
    
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Company</th>
                                    <th>Personnel Name</th>
                                    <th>Extension Name</th>
                                    <th>Total Sales</th>
                                    <th></th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($customers as $customer)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($customer->company, 0, 3)) }}
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $customer->company }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $customer->personnel_name }}
                                            </span>
                                        </td>
    
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $customer->extension_name }}
                                            </span>
                                        </td>
                                        
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($customer->total_sales ?? 0, 'PHP')
                                            </span>
                                        </td>

                                        <td class="text-center">
                                            <div class="d-inline-flex">
                                                <a href="{{ route('supplierReports.customerSalesDetails', [$customer->id, 'filter' => request()->filter, 'start' => request()->start, 'end' => request()->end]) }}" class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
    
                        @if(method_exists($customers, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $customers->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>