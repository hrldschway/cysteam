<div>
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                <div class="card-body">
                    <span
                        class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ number_format($submitted) }}</span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Submitted
                    </span>
                </div>
            </div>
        </div>
    
        <div class="col-xl-4">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                <div class="card-body">
                    <span
                        class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ number_format($notSubmitted) }}</span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Not Submitted
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Expenses
                </h3>
            </div>
            <div class="card-toolbar">
                <div wire:ignore>
                    <a class="btn btn-sm font-weight-bold mr-2" id="kt_dashboard_daterangepicker" data-toggle="tooltip"
                        title="Select daterange" data-placement="left">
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

                <button class="btn btn-sm btn-primary mr-2"
                    wire:click="$emit('openModal', 'expenses.form')">
                    <i class="flaticon-add icon-md"></i>
                    Create Expense
                </button>

                <a href="{{ route('reports.exportExpenses', 
                    ['start' => $startDateRange, 'end' => $endDateRange, 'sortBy' => $sortBy]) }}" 
                    class="btn btn-sm btn-primary">
                    <i class="la la-download"></i>
                    Export
                </a>
            </div>
        </div>
  
        <div class="card-body pt-5">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 d-flex mb-4 px-0">
                        <div class="col-md-6 pl-0 pr-2">
                            <div wire:ignore>
                                <div class="input-group d-flex flex-nowrap">
                                    <select wire:model.lazy="selectedFilter" id="status-select"
                                        class="form-control searchable-select bg-transparent">
                                        <option value="All">All</option>
                                        <option value="submitted">Submitted</option>
                                        <option value="notSubmitted">Not Submitted</option>
                                    </select>
                                    <div class="input-group-append">
                                        <span class="input-group-text" type="submit">
                                            <i class="la la-filter"></i>
                                            Status
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <div class="col-md-6 pr-0 pl-2">
                            <div wire:ignore>
                                <div class="input-group d-flex flex-nowrap">
                                    <select wire:model.lazy="sortBy" id="sort-by-select"
                                        class="form-control searchable-select bg-transparent">
                                        <option value="desc">Newest</option>
                                        <option value="asc">Oldest</option>
                                    </select>
                                    <div class="input-group-append">
                                        <span class="input-group-text" type="submit">
                                            <i class="la la-filter"></i>
                                            Sort
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-100 d-flex align-items-center">
                        <div class="form-group mb-0" style="width: 100%">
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
                    <div wire:loading.remove class="col-md-12 px-0">
                        @if ($expenses->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <th>
                                        <div class="d-flex flex-col line-height-md">
                                            <span class="text-dark-75 font-weight-bolder">Particulars</span>
                                            <span class="text-sm">Reference</span>
                                        </div>
                                    </th>
                                    <th>User</th>
                                    <th>Supplier</th>
                                    <th>Amount</th>
                                    <th class="line-height-md">Expense Date</th>
                                    <th></th>
                                </thead>
                                <tbody>
                                    @foreach ($expenses as $expense)
                                        <tr>
                                            <td>
                                                <div class="d-flex flex-col line-height-md">
                                                    <span class="text-dark-75 font-weight-bolder">
                                                        {{ $expense->particulars }}
                                                    </span>
                                                    <span class="text-dark-50 text-sm font-weight-bold">
                                                        {{ $expense->reference }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="{{ route('users.show', $expense->user_id) }}" target="_blank">
                                                    {{ $expense->user->name }}
                                                </a>
                                            </td>
                                            <td>
                                                @if($expense->supplier)
                                                    <a href="{{ route('suppliers.show', $expense->supplier_id) }}" target="_blank">
                                                        {{ $expense->supplier->name }}
                                                    </a>
                                                @endif
                                            </td>
                                            <td>
                                                @money($expense->amount, 'PHP')
                                            </td>
                                            <td>
                                                {{ date('M j, Y', strtotime($expense->expense_at)) }}
                                            </td>
                                            <td>
                                                <div class="dropdown dropdown-inline">
                                                    <a href="#"
                                                        class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                        data-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="true">
                                                        <i class="ki ki-bold-more-ver"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                                        style="">
                                                        <ul class="navi navi-hover">
                                                            <li class="navi-item">
                                                                <a href="{{ route('expenses.show', $expense->id) }}"
                                                                    class="navi-link">
                                                                    <span class="navi-icon">
                                                                        <i class="la la-eye"></i>
                                                                    </span>
                                                                    <span class="navi-text">View Details</span>
                                                                </a>
                                                            </li>

                                                            @if(!$expense->is_submitted)
                                                                <li class="navi-item">
                                                                    <a wire:click="$emit('openModal', 'expenses.form', {{ json_encode(['expenseId' => $expense->id]) }})"
                                                                        class="navi-link cursor-pointer">
                                                                        <span class="navi-icon"><i
                                                                                class="la la-pencil"></i></span>
                                                                        <span class="navi-text">Edit</span>
                                                                    </a>
                                                                </li>

                                                                <li class="navi-item">
                                                                    <a wire:click="delete({{ $expense->id }})"
                                                                        class="btn-delete-employee-schedule navi-link"
                                                                        style="cursor: pointer">
                                                                        <span class="navi-icon"><i
                                                                                class="la la-trash"></i></span>
                                                                        <span class="navi-text">Delete</span>
                                                                    </a>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if(method_exists($expenses, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $expenses->links() }}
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
                                        <span class="text-lg text-dark mt-5">There are currently no expenses.</span>
                                    @endif
                                </div>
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
        $(document).ready(function() {
            renderSortSelect();
            renderStatusSelect();

            function renderSortSelect()
            {
                $('#sort-by-select').select2({
                    placeholder: 'Select sort.',
                    width: '200px',
                    allowClear: false,
                });

                $('#sort-by-select').on('change', function(e) {
                    @this.set('sortBy', e.target.value);
                });
            }

            function renderStatusSelect()
            {
                $('#status-select').select2({
                    placeholder: 'Select a value.',
                    width: '200px',
                    allowClear: false,
                });

                $('#status-select').on('change', function(e) {
                    @this.set('selectedFilter', e.target.value);
                });
            }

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
                    @this.set('startDateRange', startDate.format('YYYY-MM-DD'));
                    @this.set('endDateRange', endDate.format('YYYY-MM-DD'));

                    if (!startDate) {
                        @this.set('endDateRange', start.format('YYYY-MM-DD'));
                    }
                });

            })
        });
    </script>
@endpush