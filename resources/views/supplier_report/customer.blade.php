<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Top 10 Customers
                </h3>
            </div>

            <div class="card-toolbar">
                <a class="btn btn-sm btn-primary" href="
                {{ route('supplierReports.exportCustomerSalesReport', 
                    ['start'=> request()->input('start') , 'end'=> request()->input('end') ]) }}">
                    <i class="icon-md la la-upload"></i> Export
                </a>
                <a href="{{ route('supplierReports.allCustomers', ['filter' => request()->filter, 'start' => request()->start,
                    'end' => request()->end]) }}" class="text-success font-weight-bold ml-5">VIEW ALL</a>
            </div>
        </div>
    
        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Name</th>
                                    <th>Contact Number</th>
                                    <th>Municipality</th>
                                    <th>Total Sales</th>
                                    <th></th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($customers as $customer)
                                    <tr>
                                        <td>
                                            {{ $customer->number }}
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($customer->file)
                                                    <a href="{{ $customer->file->url }}" target="_blank"
                                                        class="img-thumbnail mr-3">
                                                        <img src="{{ $customer->file->url }}" class="rounded-sm"
                                                            alt="image"
                                                            style="
                                                            min-width: 40px;
                                                            max-width:40px;
                                                            min-height: 40px;
                                                            max-height:40px;
                                                            object-fit: cover;">
                                                    </a>
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success mr-3">
                                                        <div class="symbol-label text-md">
                                                            {{ getNameInitials($customer->name) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="d-flex flex-col">
                                                    <span class="text-dark-75 line-height-sm d-block">
                                                        {{ $customer->name }}
                                                    </span>
                                                    <span class="text-muted font-weight-bold">
                                                        #{{ $customer->id }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $customer->contact_number ?? '' }}
                                            </span>
                                        </td>
    
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $customer->municipality ?? '' }}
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