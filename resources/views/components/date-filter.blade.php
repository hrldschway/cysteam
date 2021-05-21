<!--begin::Toolbar-->
<div class="d-flex align-items-center justify-content-center flex-wrap">
    <!--begin::Actions-->
    <a href="{{ route(request()->route()->getName(), array_merge(['filter' => 'today'], Route::current()->parameters())) }}" class="btn btn-clean {{ $filter === null || $filter == "today" ? "btn-light" : "" }} btn-sm font-weight-bold font-size-base mr-1">
        Today
    </a>
    {{-- <a href="{{ route(request()->route()->getName(), array_merge(['filter' => 'yesterday'], Route::current()->parameters())) }}" class="btn btn-clean {{ $filter == "yesterday" ? "btn-light" : "" }} btn-sm font-weight-bold font-size-base  mr-1">
        Yesterday
    </a>
    <a href="{{ route(request()->route()->getName(), array_merge(['filter' => 'last7days'], Route::current()->parameters())) }}" class="btn btn-clean {{ $filter == "last7days" ? "btn-light" : "" }} btn-sm font-weight-bold font-size-base  mr-1">
        Last 7 Days
    </a>
    <a href="{{ route(request()->route()->getName(), array_merge(['filter' => 'thismonth'], Route::current()->parameters())) }}" class="btn btn-clean {{ $filter == "thismonth" ? "btn-light" : "" }} btn-sm font-weight-bold font-size-base  mr-1">
        This Month
    </a>
    <a href="{{ route(request()->route()->getName(), array_merge(['filter' => 'lastmonth'], Route::current()->parameters())) }}" class="btn btn-clean {{ $filter == "lastmonth" ? "btn-light" : "" }} btn-sm font-weight-bold font-size-base  mr-1">
        Last Month
    </a> --}}
    <!--end::Actions-->

    <!--begin::Daterange-->
    <a href="#" class="btn btn-sm font-weight-bold mr-2" id="kt_dashboard_daterangepicker" data-toggle="tooltip" title="Select dashboard daterange" data-placement="left">
        <span class="text-muted font-size-base font-weight-bold mr-2" id="kt_dashboard_daterangepicker_title">Custom Date</span>
        <span class="text-primary font-size-base font-weight-bolder" id="kt_dashboard_daterangepicker_date">@if(request()->start){{ date('M j', strtotime(request()->start)) . ' - ' }}@endif @if(request()->end){{ date('M j', strtotime(request()->end)) }}@endif</span>
    </a>
    <!--end::Daterange-->
</div>


@section('script1')
<script>
    $(function(){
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

        $('#kt_dashboard_daterangepicker').daterangepicker(
       {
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
              monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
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
                window.location = "{{ route(request()->route()->getName(), Route::current()->parameters()) }}" + "?filter=range&start=" + start.format('YYYY-MM-DD') + "&end=" + start.format('YYYY-MM-DD');
            } else {
                window.location = "{{ route(request()->route()->getName(), Route::current()->parameters()) }}" + "?filter=range&start=" + startDate.format('YYYY-MM-DD') + "&end=" + endDate.format('YYYY-MM-DD');
            }

        });

    })
</script>
@endsection
