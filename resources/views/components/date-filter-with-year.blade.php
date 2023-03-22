<!--begin::Toolbar-->
<div class="d-flex align-items-center justify-content-center flex-wrap">
    <div class="border rounded p-1">
        <!--begin::Actions-->
        <a href="{{ route(
            request()->route()->getName(),
            array_merge(['filter' => 'today'], Route::current()->parameters()),
        ) }}"
            class="btn btn-clean {{ $filter === null || $filter == 'today' ? 'btn-light' : '' }} btn-sm font-weight-bold font-size-base mr-1">
            Today
        </a>
        <!--end::Actions-->

        <!--begin::Actions-->
        <a href="{{ route(
            request()->route()->getName(),
            array_merge(['filter' => 'currentMonth'], Route::current()->parameters()),
        ) }}"
            class="btn btn-clean {{ $filter === null || $filter == 'currentMonth' ? 'btn-primary' : '' }} btn-sm font-weight-bold font-size-base mr-1">
            This Month
        </a>
        <!--end::Actions-->

        <!--begin::Actions-->
        <a href="{{ route(
            request()->route()->getName(),
            array_merge(['filter' => 'thisYear'], Route::current()->parameters()),
        ) }}"
            class="btn btn-clean {{ $filter === null || $filter == 'thisYear' ? 'btn-light' : '' }} btn-sm font-weight-bold font-size-base mr-1">
            This Year
        </a>
        <!--end::Actions-->

        <!--begin::Daterange-->
        <a  class="btn btn-sm font-weight-bold mr-2" id="kt_dashboard_daterangepicker" data-toggle="tooltip"
            title="Select dashboard daterange" data-placement="left">
            <span class="text-muted font-size-base font-weight-bold mr-2" id="kt_dashboard_daterangepicker_title">
                Custom Date
            </span>
            <span class="text-primary font-size-base font-weight-bolder" id="kt_dashboard_daterangepicker_date">
                @if (request()->start){{ date('M j', strtotime(request()->start)) . ' - ' }}@endif
                @if (request()->end){{ date('M j', strtotime(request()->end)) }}@endif
            </span>
        </a>
        <!--end::Daterange-->
    </div>
</div>


@section('script1')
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

            $(document).on('click', '.daterangepicker .applyBtn', function() {
                const startTime = "{{ request()->startTime }}";
                const endTime = "{{ request()->endTime }}";
                let appendTime = '';
                if(startTime && endTime) appendTime = '&startTime=' + startTime + '&endTime=' + endTime;
                if (!startDate) {
                    window.location =
                        "{{ route(request()->route()->getName(), Route::current()->parameters()) }}" +
                        "?filter=range&start=" + start.format('YYYY-MM-DD') + "&end=" +
                        start.format('YYYY-MM-DD') + appendTime;
                } else {
                    if(startDate.format('YYYY-MM-DD') !== endDate.format('YYYY-MM-DD')) appendTime = '';
                    window.location =
                        "{{ route(request()->route()->getName(), Route::current()->parameters()) }}" +
                        "?filter=range&start=" + startDate.format('YYYY-MM-DD') + "&end=" + 
                        endDate.format('YYYY-MM-DD') + appendTime;
                }
            });

        })
    </script>
@endsection
