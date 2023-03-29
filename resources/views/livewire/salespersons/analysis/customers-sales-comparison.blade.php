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
                        Municipality
                    </th>
                    <th>
                        Barangay
                    </th>
                    <th>
                        {{ date('F', strtotime($last2Month)) }}
                    </th>
                    <th>
                        {{ date('F', strtotime($lastMonth)) }}
                    </th>
                    <th>
                        {{ date('F', strtotime($currentMonth)) }}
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
                                {{ $customer['municipality'] }}
                            </td>
                            <td>
                                {{ $customer['barangay'] }}
                            </td>
                            <td>
                                <div class="d-flex">
                                    <span class="text-dark-75 whitespace-no-wrap">{{ number_format($customer['last2Month']) }}&nbsp;</span>
                                    <span class="text-dark-75 whitespace-no-wrap">(@money($customer['last2MonthTotalSales'], 'PHP'))</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex">
                                    <span class="text-dark-75 whitespace-no-wrap">{{ number_format($customer['lastMonth']) }}&nbsp;</span>
                                    <span class="text-dark-75 whitespace-no-wrap">(@money($customer['lastMonthTotalSales'], 'PHP'))</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex">
                                    <span class="text-dark-75 whitespace-no-wrap">{{ number_format($customer['currentMonth']) }}&nbsp;</span>
                                    <span class="text-dark-75 whitespace-no-wrap">(@money($customer['currentMonthTotalSales'], 'PHP'))</span>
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
