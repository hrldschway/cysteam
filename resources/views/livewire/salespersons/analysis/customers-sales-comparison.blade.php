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
                    <div wire:ignore class="d-flex flex-nowrap border border-muted rounded-md p-1 ml-2">
                        @switch($overviewDisplay)
                            @case('trimestral-customer-activities')
                                <div wire:ignore>
                                    <div class="input-group d-flex flex-nowrap">
                                        <select wire:model.lazy="sortField" id="sort-field" name="sort-field"
                                            class="form-control searchable-select">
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
                            @break
                            @case('weekly-customer-activities')
                                <div wire:ignore>
                                    <div class="input-group d-flex flex-nowrap">
                                        <select wire:model.lazy="weeklySortField" id="weekly-sort-field" name="weekly-sort-field"
                                            class="form-control searchable-select">
                                            <option value="name">Name</option>
                                            <option value="municipality">Municipality</option>
                                            <option value="barangay">Barangay</option>
                                            <option value="sales_week1">1st Week Sales</option>
                                            <option value="sales_week2">2nd Week Sales</option>
                                            <option value="sales_week3">3rd Week Sales</option>
                                            <option value="sales_week4">4th Week Sales</option>
                                            <option value="po_week1">1st Week PO</option>
                                            <option value="po_week2">2nd Week PO</option>
                                            <option value="po_week3">3rd Week PO</option>
                                            <option value="po_week4">4th Week PO</option>
                                        </select>
                                    </div>
                                </div>
                            @break
                        @endswitch
                        <div wire:ignore>
                            <div class="input-group d-flex flex-nowrap ml-2">
                                <select wire:model.lazy="sortOrder" id="sort-order" name="sort-order"
                                    class="form-control searchable-select">
                                    <option value="asc">Ascending</option>
                                    <option value="desc">Descending</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex align-items-center text-muted font-weight-bold flex-nowrap mx-2">
                            <i class="fas fa-sort mr-1"></i>
                            Sort
                        </div>
                    </div>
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
            <div wire:loading class="col-md-12 mt-8">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            @if ($consolidatedCustomers->isNotEmpty())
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
                                        <td class="@if ($sortField == 'municipality') bg-light-success text-success @endif">
                                            {{ $customer->municipality }}
                                        </td>
                                        <td title="{{ $customer->barangay }}" data-toggle="tooltip" class="text-truncate @if ($sortField == 'barangay') bg-light-success text-success @endif" style="max-width: 100px">
                                            {{ $customer->barangay }}
                                        </td>
                                        <td class="whitespace-no-wrap @if ($sortField == 'last_3_month_sales' || $sortField == 'last_3_month_po') bg-light-success text-success @endif">
                                            {{ $customer->last_3_month_po }} (@money($customer->last_3_month_sales, 'PHP'))
                                        </td>
                                        <td class="whitespace-no-wrap @if ($sortField == 'last_2_month_sales' || $sortField == 'last_2_month_po') bg-light-success text-success @endif">
                                            {{ $customer->last_2_month_po }} (@money($customer->last_2_month_sales, 'PHP'))
                                        </td>
                                        <td class="whitespace-no-wrap @if ($sortField == 'last_month_sales' || $sortField == 'last_month_po') bg-light-success text-success @endif">
                                            {{ $customer->last_month_po }} (@money($customer->last_month_sales, 'PHP'))
                                        </td>
                                        <td class="whitespace-no-wrap @if ($sortField == 'current_month_sales' || $sortField == 'current_month_po') bg-light-success text-success @endif">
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
                                        <td class="@if ($weeklySortField == 'municipality') bg-light-success text-success @endif">
                                            {{ $customer->municipality }}
                                        </td>
                                        <td title="{{ $customer->barangay }}" data-toggle="tooltip" class="text-truncate @if ($weeklySortField == 'barangay') bg-light-success text-success @endif" style="max-width: 100px">
                                            {{ $customer->barangay }}
                                        </td>
                                        <td class="@if ($weeklySortField == 'sales_week1' || $weeklySortField == 'po_week1') bg-light-success text-success @endif">
                                            <div class="d-flex">
                                                <span class="text-dark-75 whitespace-no-wrap">{{ number_format($customer->po_week1) }}&nbsp;</span>
                                                <span class="text-dark-75 whitespace-no-wrap">(@money($customer->sales_week1, 'PHP'))</span>
                                            </div>
                                        </td>
                                        <td class="@if ($weeklySortField == 'sales_week2' || $weeklySortField == 'po_week2') bg-light-success text-success @endif">
                                            <div class="d-flex">
                                                <span class="text-dark-75 whitespace-no-wrap">{{ number_format($customer->po_week2) }}&nbsp;</span>
                                                <span class="text-dark-75 whitespace-no-wrap">(@money($customer->sales_week2, 'PHP'))</span>
                                            </div>
                                        </td>
                                        <td class="@if ($weeklySortField == 'sales_week3' || $weeklySortField == 'po_week3') bg-light-success text-success @endif">
                                            <div class="d-flex">
                                                <span class="text-dark-75 whitespace-no-wrap">{{ number_format($customer->po_week3) }}&nbsp;</span>
                                                <span class="text-dark-75 whitespace-no-wrap">(@money($customer->sales_week3, 'PHP'))</span>
                                            </div>
                                        </td>
                                        <td class="@if ($weeklySortField == 'sales_week4' || $weeklySortField == 'po_week4') bg-light-success text-success @endif">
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
                @if(method_exists($consolidatedCustomers, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $consolidatedCustomers->links() }}
                    </div>
                @endif
            @else
                <div class="w-100 d-flex justify-content-center">
                    <div class="d-flex flex-col align-items-center">
                        <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                        @if ($search)
                            <span class="text-lg text-dark mt-5">There are no results for "{{ $search }}".</span>
                        @else
                            <span class="text-lg text-dark mt-5">No results found.</span>
                        @endif
                    </div>
                </div>
            @endif
            
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderOverviewDisplaySelect();
            renderSortFieldSelect();
            renderSortOrderSelect();
            renderWeeklySortFieldSelect();
        });

        window.addEventListener('trimestral-sorting-selects', event => {
            renderSortFieldSelect();
            renderSortOrderSelect();
        });

        window.addEventListener('weekly-sorting-selects', event => {
            renderWeeklySortFieldSelect();
            renderSortOrderSelect();
        });

        function renderOverviewDisplaySelect() {
            $('#overview-display').select2({
                placeholder: 'Select overview display',
                width: "70%",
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

        function renderWeeklySortFieldSelect() {
            $('#weekly-sort-field').select2({
                placeholder: 'Select sort field',
                width: "100%",
            });

            $('#weekly-sort-field').on('change', function(e) {
                @this.set('weeklySortField', e.target.value);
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
