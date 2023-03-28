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
                    <th>
                        Customer
                    </th>
                    <th>
                        {{ date('F', strtotime($currentMonth)) }}
                    </th>
                    <th>
                        {{ date('F', strtotime($pastMonth1)) }}
                    </th>
                    <th>
                        {{ date('F', strtotime($pastMonth2)) }}
                    </th>
                </thead>
                <tbody>
                    @foreach ($consolidatedCustomers as $customer)
                        <tr>
                            <td>
                                <a href="{{ route('customers.show', $customer['id']) }}">
                                    {{ $customer['name'] }}
                                </a>
                            </td>
                            <td>
                                <div class="d-flex">
                                    <span class="text-dark-75 whitespace-no-wrap">{{ number_format($customer['currentMonth']) }}&nbsp;</span>
                                    <span class="text-dark-75 whitespace-no-wrap">(@money($customer['currentMonthTotalSales'], 'PHP'))</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex">
                                    <span class="text-dark-75 whitespace-no-wrap">{{ number_format($customer['pastMonth']) }}&nbsp;</span>
                                    <span class="text-dark-75 whitespace-no-wrap">(@money($customer['pastMonthTotalSales'], 'PHP'))</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex">
                                    <span class="text-dark-75 whitespace-no-wrap">{{ number_format($customer['past2Month']) }}&nbsp;</span>
                                    <span class="text-dark-75 whitespace-no-wrap">(@money($customer['past2MonthTotalSales'], 'PHP'))</span>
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
