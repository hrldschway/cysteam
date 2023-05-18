<div>
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                <div class="card-body">
                    <span
                        class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $submitted }}</span>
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
                        class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $notSubmitted }}</span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Not Submitted
                    </span>
                </div>
            </div>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif
    @if ($startDateRange && $endDateRange)
        <div class="d-flex justify-content-end">
            <a class="btn btn-primary m-2 float-right" href="
            {{ route('reports.exportExpenses', 
                [ 'start' => $startDateRange, 'end' => $endDateRange, 'sortBy' => $sortBy]) }}
                ">
                <i class="icon-xl la la-download"></i> Export
            </a>
        </div>
    @endif
    
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..."/>
    
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Search</span>
                    </div>
                </div>
            </div>

            @if(auth()->user()->hasAnyRole(['Super Admin', 'Manager', 'Admin']))
                <div class="card-toolbar">
                    <x-jet-button wire:click="openCreateModal">
                        <i class="icon-xl la la-plus text-white mr-2"></i>Expense
                    </x-jet-button>
            
                    <x-jet-dialog-modal wire:model="isModal">
                        <x-slot name="title">
                            {{ $expenseId ? 'Edit' : 'Create' }} Expense
                        </x-slot>
            
                        <x-slot name="content">
                            @if ($expenseId)
                                @include('livewire.expenses.edit')
                            @else
                                @include('livewire.expenses.form')
                            @endif
                        </x-slot>
                    </x-jet-dialog-modal>
                </div>
            @endif
        </div>
    
        <div class="card-header d-flex align-items-center">
            <div class="card-title">
                <h3 class="card-label">
                    Expenses
                </h3>
            </div>
            
            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group w-100">
                        <select wire:model="sortBy" name="sort" id="sort" class="form-control searchable-select">
                            <option value="all">All</option>
                            <option value="desc">Newest</option>
                            <option value="asc">Oldest</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Sort by<i class="la la-filter"></i></span>
                        </div>
                    </div>
                </div>

                <div wire:ignore class="ml-2">
                    <div class="input-group">
                        <select wire:model="selectedFilter" name="status" id="status"
                            class="form-control searchable-select"> 
                            <option value="All">All</option>
                            <option value="submitted">Submitted</option>
                            <option value="notSubmitted">Not Submitted</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Status
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div>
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
    
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Employee</th>
                                    <th>Particulars</th>
                                    <th>Supplier</th>
                                    <th>Amount</th>
                                    <th>Expense Date</th>
                                    <th class="text-right"></th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($expenses as $expense)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($expense->user->file)
                                                    <img src="{{ $expense->user->file->url }}"
                                                        class="img-thumbnail img-fluid text-center" style="min-height: 50px; max-height: 50px; min-width: 50px; max-width: 50px; object-fit:fill">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($expense->user->name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('users.show', $expense->user->id) }}">
                                                            {{ $expense->user->name }}
                                                        </a>
                                                    </span>
                                                    <span class="text-muted font-weight-bold">
                                                        #{{ $expense->id }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @if ($expense->employee)
                                                    <a href="{{ route('employees.show', $expense->employee->id) }}">
                                                        {{ $expense->employee->first_name . ' ' . $expense->employee->last_name }}
                                                    </a>
                                                @endif
                                            </span>
                                        </td>
    
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $expense->particulars }}
                                            </span>
                                        </td>
                                        
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @if ($expense->supplier)
                                                    <a href="{{ route('suppliers.show', $expense->supplier->id) }}">
                                                        {{ $expense->supplier->name }}
                                                    </a>
                                                @elseif ($expense->payee)
                                                    {{ $expense->payee }}
                                                @else
                                                    No supplier attached!
                                                @endif
                                            </span>
                                        </td>
    
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($expense->amount ?? 0, 'PHP')
                                            </span>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @if ($expense->expense_at)
                                                    {{ Carbon\Carbon::parse($expense->expense_at)->format('F j, Y') }}
                                                @endif
                                            </span>
                                        </td>
    
                                        <td class="text-right">
                                            <div class="dropdown dropdown-inline">
                                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                    <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            <a href="{{ route('expenses.show', $expense->id) }}" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-eye"></i></span>
                                                                <span class="navi-text">View Expense Details</span>
                                                            </a>
                                                        </li>

                                                        <li class="navi-item">
                                                            <a wire:click="openEditModal({{ $expense->id }})" class="navi-link" style="cursor:pointer">
                                                                <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                <span class="navi-text">Edit Expense</span>
                                                            </a>
                                                        </li>

                                                        @if ($expense->expenseDistributions->isEmpty())
                                                            <li class="navi-item">
                                                                <a wire:click="confirm({{ $expense->id }})" title="Delete expense" 
                                                                    class="navi-link cursor-pointer">
                                                                    <span class="navi-icon mr-1"><i class="la la-trash"></i></span>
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
                        <!--end: Datatable-->
    
                        @if(method_exists($expenses, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $expenses->links() }}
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

    window.addEventListener('swal:confirm', event => {
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete expense!",
            cancelButtonText: "No, cancel!",
            reverseButtons: true
        }).then(function(result) {
            if (result.value) {
                @this.confirmDelete(event.detail.expenseId);
            }
        });
    });

</script>
<script>
    $('#sort').on('change', function (e) {
        @this.set('sortBy', e.target.value);
    });
</script>
<script>
    $('#status').on('change', function (e) {
        @this.set('selectedFilter', e.target.value);
    });
</script>
@endpush