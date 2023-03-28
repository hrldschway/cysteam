<div class="col-md-12">
    <div class="card card-custom card-stretch">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Customers Sales Comparison
                </h3>
            </div>
        </div>
        <div class="card-body pt-3">
            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                <thead>
                    <th class="text-left">
                        Customer
                    </th>
                    <th class="text-center">
                        {{ date('F', strtotime($currentMonth)) }}
                    </th>
                    <th class="text-center">
                        {{ date('F', strtotime($pastMonth1)) }}
                    </th>
                    <th class="text-center">
                        {{ date('F', strtotime($pastMonth2)) }}
                    </th>
                </thead>
                <tbody>
                    @foreach ($consolidatedCustomers as $customer)
                        <tr>
                            <td class="text-left">
                                <a href="{{ route('customers.show', $customer['id']) }}">
                                    {{ $customer['name'] }}
                                </a>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center">
                                    <div class="col-md-6 d-flex flex-col align-items-end pr-2">
                                        <span class="text-muted whitespace-no-wrap">Recurring Order:</span>
                                        <span class="text-muted whitespace-no-wrap">Total Sales:</span>
                                    </div>
                                    <div class="col-md-6 d-flex flex-col align-items-start pl-2">
                                        <span class="text-dark-75">{{ number_format($customer['currentMonth']) }}</span>
                                        <span class="text-dark-75">@money($customer['currentMonthTotalSales'], 'PHP')</span>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center">
                                    <div class="col-md-6 d-flex flex-col align-items-end pr-2">
                                        <span class="text-muted whitespace-no-wrap">Recurring Order:</span>
                                        <span class="text-muted whitespace-no-wrap">Total Sales:</span>
                                    </div>
                                    <div class="col-md-6 d-flex flex-col align-items-start pl-2">
                                        <span class="text-dark-75">{{ number_format($customer['pastMonth']) }} </span>
                                        <span class="text-dark-75">@money($customer['pastMonthTotalSales'], 'PHP')</span>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center">
                                    <div class="col-md-6 d-flex flex-col align-items-end pr-2">
                                        <span class="text-muted whitespace-no-wrap">Recurring Order:</span>
                                        <span class="text-muted whitespace-no-wrap">Total Sales:</span>
                                    </div>
                                    <div class="col-md-6 d-flex flex-col align-items-start pl-2">
                                        <span class="text-dark-75">{{ number_format($customer['past2Month']) }} </span>
                                        <span class="text-dark-75">@money($customer['past2MonthTotalSales'], 'PHP')</span>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if(method_exists($consolidatedCustomers, 'links'))
                <div class="d-flex justify-content-center">
                    {{ $consolidatedCustomers->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
