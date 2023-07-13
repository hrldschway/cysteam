<div>
    <div class="card card-custom card-stretch">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Inventory Withdrawals
                </h3>
            </div>
            <div class="card-toolbar">
                <div wire:ignore class="d-flex align-items">
                    <a class="btn btn-sm font-weight-bold" id="kt_dashboard_daterangepicker" data-toggle="tooltip"
                        title="Select daterange" data-placement="left">
                        <span class="text-muted font-size-base font-weight-bold"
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
                    <button wire:click="close" id="closeDateFilter" class="mt-1 mr-2" style="display:none;" title="Clear daterange" data-toggle="tooltip">
                        <span><i class="las la-times-circle"></i></span>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body pt-5">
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
            <div wire:loading.remove>
                @if ($inventoryWithdrawals->isNotEmpty())
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                        <thead>
                            <th>
                                Employee
                            </th>
                            <th class="whitespace-no-wrap">
                                Customer
                            </th>
                            <th class="whitespace-no-wrap">
                                Description
                            </th>
                            <th class="whitespace-no-wrap">
                                Total Cost
                            </th>
                            <th class="whitespace-no-wrap">
                                Total Sales
                            </th>
                            <th class="whitespace-no-wrap">
                                Date
                            </th>
                        </thead>
                        <tbody>
                            @foreach ($inventoryWithdrawals as $inventoryWithdrawal)
                                <tr>
                                    <td>
                                        <a href="{{ route('employees.show', $inventoryWithdrawal->employee->id) }}">
                                            {{ $inventoryWithdrawal->employee->full_name }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($inventoryWithdrawal->customer)
                                            <a href="{{ route('customers.show', $inventoryWithdrawal->customer->id) }}">
                                                {{ $inventoryWithdrawal->customer->name }}
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $inventoryWithdrawal->description ?? '' }}
                                    </td>
                                    <td>
                                        @money($inventoryWithdrawal->total_amount ?? 0, 'PHP')
                                    </td>
                                    <td>
                                        @money($inventoryWithdrawal->total_sales ?? 0, 'PHP')
                                    </td>
                                    <td>
                                        @if($inventoryWithdrawal->date)
                                            {{ date('F j, Y', strtotime($inventoryWithdrawal->date)) }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if(method_exists($inventoryWithdrawals, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $inventoryWithdrawals->links() }}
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
                                <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                            @else
                                <span class="text-lg text-dark mt-5">There are currently no items.</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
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
            }, function(start, end, label) {
                startDate = start;
                endDate = end;
                @this.set('start', startDate.format('YYYY-MM-DD'));
                @this.set('end', endDate.format('YYYY-MM-DD'));
                cb(start, end, '');
            });

            $(document).on('click', '.daterangepicker .applyBtn', function(e) {
                @this.set('start', startDate.format('YYYY-MM-DD'));
                @this.set('end', endDate.format('YYYY-MM-DD'));
                if (!startDate) {
                    @this.set('end', start.format('YYYY-MM-DD'));
                }
            });
        });
    </script>
@endpush
