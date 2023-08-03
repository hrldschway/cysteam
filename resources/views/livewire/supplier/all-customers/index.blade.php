<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Top Customers
                </h3>
            </div>

            <div class="card-toolbar">
                <a class="btn btn-sm btn-primary mr-5" href="
                {{ route('supplierReports.exportCustomerSalesReport', 
                    ['start'=> request()->input('start') , 'end'=> request()->input('end') ]) }}">
                    <i class="icon-md la la-upload"></i> Export
                </a>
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