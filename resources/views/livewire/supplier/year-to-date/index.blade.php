<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Sales Year To Date
                </h3>
            </div>
        </div>

        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th></th>
                                    @foreach ($months as $month)
                                        <th>{{ $month }}</th>
                                    @endforeach
                                </tr>
                            </thead>

                            <tbody>
                                @php
                                    $previousYear = \Carbon\Carbon::now()->subYear()->year;
                                    $currentYear = \Carbon\Carbon::now()->year;
                                @endphp
                                <tr>
                                    <td>
                                        <span class="text-dark-75 font-weight-bolder">
                                            {{ $previousYear }}
                                        </span>
                                    </td>
                                    @foreach ($previousYearMonths as $previousYearMonth)
                                        <td>
                                            @money($previousYearMonth, 'PHP')
                                        </td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td>
                                        <span class="text-dark-75 font-weight-bolder">
                                            {{ $currentYear }}
                                        </span>
                                    </td>
                                    @foreach ($currentYearMonths as $currentYearMonth)
                                        <td>
                                            @money($currentYearMonth, 'PHP')
                                        </td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Sales Year To Date
                </h3>
            </div>
        </div>

        <div class="card-body pt-0">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    <div id="chart"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            const options = {
                series: [{
                    name: 'Previous Year',
                    data: @this.previousYearMonths
                }, {
                    name: 'Current Year',
                    data: @this.currentYearMonths
                }],
                chart: {
                    height: 500,
                    type: 'area'
                },
                dataLabels: {
                    enabled: false
                },
                legend: {
                    position: 'top'
                },
                stroke: {
                    curve: 'smooth'
                },
                xaxis: {
                    type: 'category',
                    categories: @this.months
                },
                yaxis: {
                    labels: {
                        formatter: function(value) {
                            return '₱' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                        }
                    }
                },
                tooltip: {
                    x: {
                        format: 'dd/MM/yy HH:mm'
                    },
                },
            };

            var chart = new ApexCharts(document.querySelector("#chart"), options);
            chart.render();
        })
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
