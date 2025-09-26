<div>
    <div class="d-flex justify-content-end">
        <a class="btn btn-primary m-2 float-right"
            href="
         {{ route('collections.exportStatementOfAccount', [
             'search' => $search,
             'salesPerson' => $selectedSalesperson,
             'startDate' => $startDateRange,
             'endDate' => $endDateRange,
         ]) }}">
            <i class="icon-xl la la-download"></i> Export
        </a>
    </div>

    <div class="card card-custom mb-10">
        <div class="card-header d-flex flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Statement of Accounts
                </h3>
            </div>
            <div class="card-toolbar">
                <div wire:ignore>
                    <a class="btn btn-sm font-weight-bold mr-2" id="kt_dashboard_daterangepicker" data-toggle="tooltip"
                        title="Select SOA daterange" data-placement="left">
                        <span class="text-muted font-size-base font-weight-bold mr-2"
                            id="kt_dashboard_daterangepicker_title">Custom Date</span>
                        <span class="text-primary font-size-base font-weight-bolder"
                            id="kt_dashboard_daterangepicker_date">
                            @if (request()->start)
                                {{ date('M j', strtotime(request()->start)) . ' - ' }}
                            @endif

                            @if (request()->end)
                                {{ date('M j', strtotime(request()->end)) }}
                            @endif
                        </span>
                    </a>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="d-flex justify-content-between mb-5">
                <div class="col-md-6 px-0">
                    <div wire:ignore>
                        <div class="input-group d-flex justify-content-start">
                            <select wire:model="selectedFilter" name="filter" id="filter"
                                class="form-control searchable-select" style="width: 70%">
                                <option value="All">All</option>
                                <option value="Upcoming">Due date</option>
                                <option value="NoDate">No Due date</option>
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Filter
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 px-0">
                    <div wire:ignore>
                        <div class="input-group d-flex justify-content-end">
                            <select wire:model="selectedSalesperson" name="selectedSalesperson" id="selectedSalesperson"
                                class="form-control searchable-select" style="width: 50%">
                                <option value="All">All</option>
                                @foreach ($salespersons as $salespersons)
                                    <option value="{{ $salespersons->name }}">
                                        {{ $salespersons->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Salesperson
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group w-100">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table
                    class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>SI/DR Number</th>
                            <th>Source Type</th>
                            <th>Balance</th>
                            <th>Due Date</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($collectionTransactions as $collectionTransaction)
                            <tr>
                                <td>
                                    <div class="d-flex flex-column">
                                        <a
                                            href="{{ route('customers.show', $collectionTransaction->collection->customer->id) }}">
                                            @if (!$collectionTransaction->collection->customer->company)
                                                {{ $collectionTransaction->collection->customer->personnel_name }}
                                            @else
                                                {{ $collectionTransaction->collection->customer->company }}
                                            @endif
                                        </a>
                                        @if (config('modules.distributor_pos'))
                                            <span class="text-muted">
                                                {{ $collectionTransaction->collection->customer->extension_name }}
                                            </span>
                                        @else
                                            <span class="text-muted">
                                                {{ $collectionTransaction->collection->customer->personnel_name }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @switch($collectionTransaction->source_type)
                                        @case('App\Models\Cart')
                                            @if ($collectionTransaction->source->si_number)
                                                <span>{{ $collectionTransaction->source->si_number }} </span>
                                            @elseif ($collectionTransaction->source->dr_number)
                                                <span>{{ $collectionTransaction->source->dr_number }} </span>
                                            @else
                                                <span>{{ $collectionTransaction->source->reference_number }} </span>
                                            @endif
                                        @break

                                        @case('App\Models\Debt')
                                            <span>Debt</span>
                                        @break
                                    @endswitch
                                </td>
                                <td>
                                    @if ($collectionTransaction->source_type == 'App\Models\Cart')
                                        Cart
                                    @else
                                        Debt
                                    @endif
                                </td>
                                <td>@money($collectionTransaction->balance ?? 0, 'PHP')</td>
                                <td>
                                    @if ($collectionTransaction->due_date_at)
                                        {{ date('F j, Y', strtotime($collectionTransaction->due_date_at)) }}
                                    @endif
                                </td>
                                <td class="text-right">
                                    @switch($collectionTransaction->source_type)
                                        @case('App\Models\Cart')
                                            <div class="dropdown dropdown-inline">
                                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                    <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            <a href="{{ route('reports.receiptDetail', $collectionTransaction->source_id) }}"
                                                                class="navi-link">
                                                                <span class="navi-icon"><i class="la la-receipt"></i></span>
                                                                <span class="navi-text">View Receipt</span>
                                                            </a>
                                                        </li>
                                                        <li class="navi-item">
                                                            <a href="{{ route('payments.create', [$collectionTransaction->collection->id, $collectionTransaction->id]) }}"
                                                                class="navi-link">
                                                                <span class="navi-icon"><i class="la la-credit-card"></i></span>
                                                                <span class="navi-text">Make Payment</span>
                                                            </a>
                                                        </li>
                                                        <li class="navi-item">
                                                            <a href="{{ route('collections.histories', [$collectionTransaction->collection->id, $collectionTransaction->id]) }}"
                                                                class="navi-link">
                                                                <span class="navi-icon"><i class="la la-history"></i></span>
                                                                <span class="navi-text">History</span>
                                                            </a>
                                                        </li>
                                                        <li class="navi-item">
                                                            <a href="{{ route('cart.setDueDate', [$collectionTransaction->source_id, $collectionTransaction->id]) }}"
                                                                class="navi-link">
                                                                <span class="navi-icon"><i class="la la-calendar"></i></span>
                                                                <span class="navi-text">Set Due Date</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        @break

                                        @case('App\Models\Debt')
                                            <div class="dropdown dropdown-inline">
                                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                                    style="">
                                                    <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            <a href="{{ route('payments.create', [$collectionTransaction->collection->id, $collectionTransaction->id]) }}"
                                                                class="navi-link">
                                                                <span class="navi-icon"><i
                                                                        class="la la-credit-card"></i></span>
                                                                <span class="navi-text">Make Payment</span>
                                                            </a>
                                                        </li>
                                                        <li class="navi-item">
                                                            {{-- Todo: View details of debt --}}
                                                            <a href="" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-eye"></i></span>
                                                                <span class="navi-text">View Details</span>
                                                            </a>
                                                        </li>
                                                        <li class="navi-item">
                                                            {{-- Todo: set due date of CollectionTransaction --}}
                                                            <a href="" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-calendar"></i></span>
                                                                <span class="navi-text">Set Due Date</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        @break

                                        @default
                                    @endswitch
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if (method_exists($collectionTransactions, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $collectionTransactions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#selectedSalesperson').on('change', function(e) {
            @this.set('selectedSalesperson', e.target.value);
            @this.resetPage();
        });
    </script>
    <script>
        $('#filter').on('change', function(e) {
            @this.set('selectedFilter', e.target.value);
            @this.resetPage();
        });
    </script>
    <script>
        $(function() {
            var start = moment("{{ request()->start ?? now() }}");
            var end = moment("{{ request()->end ?? now() }}");
            var startDate = "";
            var endDate = "";

            function cb(start, end, label) {
                var title = '';
                var range = '';

                if ((end - start) < 100 || label == 'Today') {
                    title = 'Today:';
                    range = start.format('MMM D');
                } else {
                    range = start.format('MMM D') + ' - ' + end.format('MMM D');
                }

                $('#kt_dashboard_daterangepicker_date').html(range);
                $('#kt_dashboard_daterangepicker_title').html(title);
            }

            $('#kt_dashboard_daterangepicker').daterangepicker({
                    startDate: start,
                    endDate: end,
                    opens: 'left',
                    buttonClasses: ['btn btn-default'],
                    applyClass: 'btn-small btn-primary',
                    cancelClass: 'btn-small',
                    format: 'YYYY-MM-DD',
                    separator: ' to ',
                    locale: {
                        applyLabel: 'Submit',
                        fromLabel: 'From',
                        toLabel: 'To',
                        customRangeLabel: 'Custom Range',
                        monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August',
                            'September', 'October', 'November', 'December'
                        ],
                        firstDay: 1
                    }
                },
                function(start, end, label) {
                    console.log("Callback has been called!");
                    startDate = start;
                    endDate = end;

                    cb(start, end, '');

                });

            $(document).on('click', '.daterangepicker .applyBtn', function(e) {
                @this.set('startDateRange', startDate.format('YYYY-MM-DD'));
                @this.set('endDateRange', endDate.format('YYYY-MM-DD'));
                console.log(startDate.format('YYYY-MM-DD'));
                console.log(endDate.format('YYYY-MM-DD'));

                if (!startDate) {
                    @this.set('endDateRange', start.format('YYYY-MM-DD'));
                }
            });

        })
    </script>
@endpush
