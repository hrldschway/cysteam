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

        <!--begin::Daterange-->
        <a href="#" class="btn btn-sm font-weight-bold mr-2" id="kt_dashboard_daterangepicker" data-toggle="tooltip"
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

    <div id="time_range" class="ml-2 border rounded pl-2 p-1">
        @php
            $dateFilters = [];
            switch (request()->filter) {
                case 'range':
                    $dateFilters = ['filter' => 'range', 'start' => request()->start, 'end' => request()->end];
                    break;
                case 'today':
                    $dateFilters = ['filter' => 'today'];
                    break;
            }
        @endphp
        <span class="text-muted font-size-base font-weight-bold mr-2" id="kt_dashboard_daterangepicker_title">
            Time Range
        </span>
        <input style="width: 80px;" class="btn btn-sm text-primary font-size-base font-weight-bolder" id="start_time"
            name="start_time" value="{{ request()->startTime ?? Carbon\Carbon::now()->format('H:i A') }}" type="text"
            readonly />
        <span class="text-muted font-size-base font-weight-bold mr-2" id="kt_dashboard_daterangepicker_title">
            to
        </span>
        <input style="width: 80px;" class="btn btn-sm text-primary font-size-base font-weight-bolder" id="end_time"
            name="end_time" value="{{ request()->endTime ?? Carbon\Carbon::now()->format('H:i A') }}" type="text"
            readonly />
        <button id="apply_time_range" type="submit" class="btn btn-sm btn-primary mr-2">
            Apply
        </button>
    </div>
</div>


@section('script1')
    <script>
        $(document).ready(function() {
            const startDate = "{{ request()->start }}";
            const endDate = "{{ request()->end }}";
            const isToday = "{{ request()->filter == 'today' }}";
            console.log('is today: ', isToday);
            if (startDate && endDate && (startDate === endDate) || isToday) {
                $('#time_range').show();
            } else {
                $('#time_range').hide();
            }

            $('#apply_time_range').on('click', function() {
                const filter = "{{ request()->filter }}";
                const startTime = encodeURI($('#start_time').val());
                const endTime = encodeURI($('#end_time').val());
                console.log('start time: ', startTime);
                console.log('end time: ', endTime);
                switch (filter) {
                    case 'range':
                        window.location =
                            "{{ route(
                                request()->route()->getName(),
                                Route::current()->parameters(),
                            ) }}" +
                            "?filter=range&start=" + start.format('YYYY-MM-DD') + "&end=" + start.format(
                                'YYYY-MM-DD') + '&startTime=' + startTime + '&endTime='.endTime;
                        break;
                    case 'today':
                    window.location =
                            "{{ route(
                                request()->route()->getName(),
                                Route::current()->parameters(),
                            ) }}" +
                            "?filter=today" + '&startTime=' + startTime + '&endTime=' + endTime;
                        break;
                }
            });
        });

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
                if (!startDate) {
                    window.location =
                        "{{ route(
                            request()->route()->getName(),
                            Route::current()->parameters(),
                        ) }}" +
                        "?filter=range&start=" + start.format('YYYY-MM-DD') + "&end=" + start.format(
                            'YYYY-MM-DD');
                } else {
                    window.location =
                        "{{ route(
                            request()->route()->getName(),
                            Route::current()->parameters(),
                        ) }}" +
                        "?filter=range&start=" + startDate.format('YYYY-MM-DD') + "&end=" + endDate.format(
                            'YYYY-MM-DD');
                }
            });

        })

        // default time
        $('#start_time').timepicker({
            defaultTime: "{{ Carbon\Carbon::now()->format('H:i A') }}",
            minuteStep: 1,
            showMeridian: true
        });

        $('#end_time').timepicker({
            defaultTime: "{{ Carbon\Carbon::now()->format('H:i A') }}",
            minuteStep: 1,
            showMeridian: true
        });
    </script>
@endsection
