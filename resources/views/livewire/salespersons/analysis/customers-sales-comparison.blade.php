<div class="col-md-12">
    <div class="card card-custom card-stretch">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Comparative Sales Per Customer
                </h3>
            </div>
            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group d-flex flex-nowrap">
                        <select wire:model.lazy="overviewDisplay" name="overview-display" id="overview-display"
                            class="form-control searchable-select">
                            <option value="trimestral-customer-activities">Current month & last 2 months</option>
                            <option value="weekly-customer-activities">Weeks in current month</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body pt-3">
            <div wire:loading class="col-md-12">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            @switch($overviewDisplay)
                @case('trimestral-customer-activities')
                    <table wire:loading.remove class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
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
                                    <td title="{{ $customer['barangay'] }}" data-toggle="tooltip" class="text-truncate" style="max-width: 100px">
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
                @break
                @case('weekly-customer-activities')
                    <table wire:loading.remove class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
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
                                1st Week
                            </th>
                            <th>
                                2nd Week
                            </th>
                            <th>
                                3rd Week
                            </th>
                            <th>
                                4th Week
                            </th>
                        </thead>
                        <tbody>
                            @foreach ($consolidatedCustomers as $customer)
                                <tr>
                                    <td>
                                        <a href="{{ route('customers.show', $customer->id) }}">
                                            {{ $customer->name }}
                                        </a>
                                    </td>
                                    <td>
                                        {{ $customer->municipality }}
                                    </td>
                                    <td title="{{ $customer->barangay }}" data-toggle="tooltip" class="text-truncate" style="max-width: 100px">
                                        {{ $customer->barangay }}
                                    </td>
                                    <td>
                                        <div class="d-flex">
                                            <span class="text-dark-75 whitespace-no-wrap">{{ number_format($customer->po_week1) }}&nbsp;</span>
                                            <span class="text-dark-75 whitespace-no-wrap">(@money($customer->sales_week1, 'PHP'))</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex">
                                            <span class="text-dark-75 whitespace-no-wrap">{{ number_format($customer->po_week2) }}&nbsp;</span>
                                            <span class="text-dark-75 whitespace-no-wrap">(@money($customer->sales_week2, 'PHP'))</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex">
                                            <span class="text-dark-75 whitespace-no-wrap">{{ number_format($customer->po_week3) }}&nbsp;</span>
                                            <span class="text-dark-75 whitespace-no-wrap">(@money($customer->sales_week3, 'PHP'))</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex">
                                            <span class="text-dark-75 whitespace-no-wrap">{{ number_format($customer->po_week4) }}&nbsp;</span>
                                            <span class="text-dark-75 whitespace-no-wrap">(@money($customer->sales_week4, 'PHP'))</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @break
            @endswitch
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderOverviewDisplaySelect();
        });

        function renderOverviewDisplaySelect() {
            $('#overview-display').select2({
                placeholder: 'Select overview display',
                width: "100%",
            });

            $('#overview-display').on('change', function(e) {
                @this.set('overviewDisplay', e.target.value);
            });
        }
    </script>
@endpush
