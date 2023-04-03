<div class="col-md-12">
    <div class="card card-custom card-stretch">
        <div class="card-header flex-nowrap">
            <div class="card-title">
                <h3 class="card-label whitespace-no-wrap">
                    Comparative Sales Per Customer
                </h3>
            </div>
            <div class="card-toolbar">
                <div class="d-flex align-items-center flex-nowrap">
                    <div wire:ignore>
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model.lazy="overviewDisplay" name="overview-display" id="overview-display"
                                class="form-control searchable-select">
                                <option value="trimestral-customer-activities">Current month & last 3 months</option>
                                <option value="weekly-customer-activities">Weeks in current month</option>
                            </select>
                        </div>
                    </div>
                    @switch($overviewDisplay)
                        @case('trimestral-customer-activities')
                            <div class="d-flex flex-nowrap border border-muted rounded-md p-1 ml-2">
                                <div wire:ignore>
                                    <div class="input-group d-flex flex-nowrap">
                                        <select wire:model.lazy="sortField" id="sort-field" name="sort-field"
                                            class="form-control searchable-select p-1">
                                            <option value="name">Name</option>
                                            <option value="municipality">Municipality</option>
                                            <option value="barangay">Barangay</option>
                                            <option value="current_month_sales">Current Month Sales</option>
                                            <option value="last_month_sales">Last Month Sales</option>
                                            <option value="last_2_month_sales">Last 2 Month Sales</option>
                                            <option value="last_3_month_sales">Last 3 Month Sales</option>
                                            <option value="current_month_po">Current Month PO</option>
                                            <option value="last_month_po">Last Month PO</option>
                                            <option value="last_2_month_po">Last 2 Month PO</option>
                                            <option value="last_3_month_po">Last 3 Month PO</option>
                                        </select>
                                    </div>
                                </div>
                                <div wire:ignore>
                                    <div class="input-group d-flex flex-nowrap ml-2">
                                        <select wire:model.lazy="sortOrder" id="sort-order" name="sort-order"
                                            class="form-control searchable-select p-1">
                                            <option value="asc">Ascending</option>
                                            <option value="desc">Descending</option>
                                        </select>
                                    </div>
                                </div>
                                <span class="d-flex align-items-center text-muted font-weight-bold flex-nowrap mx-2">
                                    <i class="fas fa-sort mr-1"></i>
                                    Sort
                                </span>
                            </div>
                            @break
                    @endswitch
                </div>
            </div>
        </div>
        <div class="card-body pt-3">
            <div class="w-100">
                <div class="form-group mb-0">
                    <div class="input-group">
                        <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </div>
            <div wire:loading class="col-md-12 mt-3">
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
                                {{ date('F', strtotime($last3Month)) }}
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
                                    <td class="whitespace-no-wrap">
                                        {{ $customer->last_3_month_po }} (@money($customer->last_3_month_sales, 'PHP'))
                                    </td>
                                    <td class="whitespace-no-wrap">
                                        {{ $customer->last_2_month_po }} (@money($customer->last_2_month_sales, 'PHP'))
                                    </td>
                                    <td class="whitespace-no-wrap">
                                        {{ $customer->last_month_po }} (@money($customer->last_month_sales, 'PHP'))
                                    </td>
                                    <td class="whitespace-no-wrap">
                                        {{ $customer->current_month_po }} (@money($customer->current_month_sales, 'PHP'))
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
            renderSortFieldSelect();
            renderSortOrderSelect();
        });

        window.addEventListener('render-sorting-selects', event => {
            renderSortFieldSelect();
            renderSortOrderSelect();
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

        function renderSortFieldSelect() {
            $('#sort-field').select2({
                placeholder: 'Select sort field',
                width: "100%",
            });

            $('#sort-field').on('change', function(e) {
                @this.set('sortField', e.target.value);
            });
        }

        function renderSortOrderSelect() {
            $('#sort-order').select2({
                placeholder: 'Select sort order',
                width: "100%",
            });

            $('#sort-order').on('change', function(e) {
                @this.set('sortOrder', e.target.value);
            });
        }
    </script>
@endpush
