<div class="row d-flex justify-content-between w-100">
    <div class="col-12 d-flex justify-content-between">
        <div class="col-5">
            <div class="form-group">
                <div class="input-group">
                    <input wire:model="search" type="text" 
                        class="form-control" placeholder="Search for...">
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex w-100 justify-content-end">
            <div class="-mr-2">
                <div class="input-group mb-3">
                    <div wire:ignore>
                        <a class="btn btn-sm font-weight-bold mr-2" id="kt_dashboard_daterangepicker" data-toggle="tooltip"
                            title="Select dashboard daterange" data-placement="left">
                            <span class="text-muted font-size-base font-weight-bold mr-2"
                                id="kt_dashboard_daterangepicker_title">Custom Date</span>
                            <span class="text-primary font-size-base font-weight-bolder" id="kt_dashboard_daterangepicker_date">
                                @if(request()->start)
                                {{ date('M j', strtotime(request()->start)) . ' - ' }}
                                @endif
                                @if(request()->end)
                                {{ date('M j', strtotime(request()->end)) }}
                                @endif
                            </span>
                        </a>
                    </div>
                </div>
            </div>
    
            <div class="col-5">
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <label class="input-group-text" for="filterBy">Filter By</label>
                    </div>
                    <select wire:model="sortBy" class="custom-select" id="filterBy">
                        <option value="name">Name</option>
                        <option value="highest">Highest</option>
                        <option value="lowest">Lowest</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card table-responsive card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Sales By Customer Category
                    </h3>
                </div>
            </div>
            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <!--begin: Datatable-->
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                                <thead>
                                    <tr>
                                        <th>Customer Category</th>
                                        <th>Total Sales</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($customerCategories as $customerCategory)
                                        <tr>
                                            <td>
                                                @if($customerCategory['id'])
                                                    <a href="{{ route('customerCategories.show', $customerCategory['id']) }}">
                                                        {{ $customerCategory['name'] }}
                                                    </a>
                                                @else
                                                    <span>{{ $customerCategory['name'] }}</span>
                                                @endif
                                            </td>
                                            <td>@money($customerCategory['sales'] ?? 0, 'PHP')</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!--end: Datatable-->

                            @if(method_exists($customerCategories, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $customerCategories->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(function () {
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
                function (start, end, label) {
                    console.log("Callback has been called!");
                    startDate = start;
                    endDate = end;

                    cb(start, end, '');

                });

            $(document).on('click', '.daterangepicker .applyBtn', function (e) {
                @this.set('startDate', startDate.format('YYYY-MM-DD'));
                @this.set('endDate', endDate.format('YYYY-MM-DD'));

                if (!startDate) {
                    @this.set('endDate', start.format('YYYY-MM-DD'));
                }
            });

        })

    </script>
@endpush