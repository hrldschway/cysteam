<!--begin::Toolbar-->
<div class="d-flex align-items-center">
    <!--begin::Actions-->
    <a href="{{ route('dashboard', ['filter' => 'today']) }}" class="btn btn-clean {{ $filter === "" || $filter == "today" ? "btn-light" : "" }} btn-sm font-weight-bold font-size-base mr-1">
        Today
    </a>
    <a href="{{ route('dashboard', ['filter' => 'yesterday']) }}" class="btn btn-clean {{ $filter == "yesterday" ? "btn-light" : "" }} btn-sm font-weight-bold font-size-base  mr-1">
        Yesterday
    </a>
    <a href="{{ route('dashboard', ['filter' => 'last7days']) }}" class="btn btn-clean {{ $filter == "last7days" ? "btn-light" : "" }} btn-sm font-weight-bold font-size-base  mr-1">
        Last 7 Days
    </a>
    <a href="{{ route('dashboard', ['filter' => 'thismonth']) }}" class="btn btn-clean {{ $filter == "thismonth" ? "btn-light" : "" }} btn-sm font-weight-bold font-size-base  mr-1">
        This Month
    </a>
    <a href="{{ route('dashboard', ['filter' => 'lastmonth']) }}" class="btn btn-clean {{ $filter == "lastmonth" ? "btn-light" : "" }} btn-sm font-weight-bold font-size-base  mr-1">
        Last Month
    </a>
    <!--end::Actions-->

    <!--begin::Daterange-->
    <a href="#" class="btn btn-sm btn-light font-weight-bold mr-2" id="kt_dashboard_daterangepicker" data-toggle="tooltip" title="Select dashboard daterange" data-placement="left">
        <span class="text-muted font-size-base font-weight-bold mr-2" id="kt_dashboard_daterangepicker_title">Today</span>
        <span class="text-primary font-size-base font-weight-bolder" id="kt_dashboard_daterangepicker_date">Aug 16</span>
    </a>
    <!--end::Daterange-->
</div>


@section('scripts')
<script>

    var yesterday = "{{ route('dashboard', ['filter' => 'yesterday']) }}";
    var last7days = "{{ route('dashboard', ['filter' => 'last7days']) }}";
    var last30days = "{{ route('dashboard', ['filter' => 'last30days']) }}";

    $(function(){
        // var picker = $('#kt_dashboard_daterangepicker');
        var start = moment();
        var end = moment();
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

        // picker.daterangepicker({
        //     direction: KTUtil.isRTL(),
        //     startDate: start,
        //     endDate: end,
        //     opens: 'left',
        //     applyClass: 'btn-primary',
        //     cancelClass: 'btn-light-primary',
        //     function(start, end) {
        //         console.log("Callback has been called!");
        //         startDate = start;
        //         endDate = end;
        //     }
        // }, cb);

        // cb(start, end, '');
    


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

        


        $(document).on('click', '.daterangepicker .applyBtn', function(){
            if (!startDate) {
                window.location = "/?filter=range&start=" + start.format('YYYY-MM-DD') + "&end=" + start.format('YYYY-MM-DD');
            }else{
                window.location = "/?filter=range&start=" + startDate.format('YYYY-MM-DD') + "&end=" + endDate.format('YYYY-MM-DD');
            }
            
        });

    })
</script>
@endsection