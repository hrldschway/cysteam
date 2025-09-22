<div>
    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card card-custom gutter-b card-stretch">
                <div class="card-body d-flex align-items-center py-5 px-6">
                    <div class="symbol symbol-45 symbol-light mr-4">
                        <span class="symbol-label">
                            <span class="svg-icon svg-icon-2x svg-icon-danger">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 2C17.523 2 22 6.477 22 12C22 17.523 17.523 22 12 22C6.477 22 2 17.523 2 12C2 6.477 6.477 2 12 2ZM15.707 8.707L12 12.414L8.293 8.707L6.879 10.121L10.586 13.828L6.879 17.535L8.293 18.949L12 15.242L15.707 18.949L17.121 17.535L13.414 13.828L17.121 10.121L15.707 8.707Z" fill="currentColor"/>
                                </svg>
                            </span>
                        </span>
                    </div>
                    <div>
                        <div class="text-dark-75 font-weight-bolder font-size-h3 mb-0">
                            {{ formattedNumber($totalTransactions) }}
                        </div>
                        <div class="text-muted font-weight-bold">Total Cancelled</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card card-custom gutter-b card-stretch">
                <div class="card-body d-flex align-items-center py-5 px-6">
                    <div class="symbol symbol-45 symbol-light-warning mr-4">
                        <span class="symbol-label">
                            <span class="svg-icon svg-icon-2x svg-icon-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M5.78001 21.115L15.28 21.949C15.66 21.984 16.034 21.878 16.3 21.6557C16.566 21.4334 16.716 21.1024 16.716 20.7557V16.8669L20.5 12.558C20.744 12.285 20.873 11.924 20.85 11.558C20.827 11.192 20.655 10.849 20.374 10.608L17.378 8.00103C17.031 7.70803 16.558 7.60403 16.123 7.72903L3.32801 11.458C2.89301 11.583 2.56201 11.918 2.43301 12.359C2.30401 12.8 2.39801 13.273 2.68901 13.628L5.78001 21.115Z" fill="currentColor"/>
                                </svg>
                            </span>
                        </span>
                    </div>
                    <div>
                        <div class="text-dark-75 font-weight-bolder font-size-h3 mb-0">
                            @money($totalCancelledTransactionsAmount, 'PHP')
                        </div>
                        <div class="text-muted font-weight-bold">Total Amount</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card card-custom gutter-b card-stretch">
                <div class="card-body d-flex align-items-center py-5 px-6">
                    <div class="symbol symbol-45 symbol-light-info mr-4">
                        <span class="symbol-label">
                            <span class="svg-icon svg-icon-2x svg-icon-info">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M11.2929 2.70711C11.6834 2.31658 12.3166 2.31658 12.7071 2.70711L15.2929 5.29289C15.6834 5.68342 15.6834 6.31658 15.2929 6.70711L12.7071 9.29289C12.3166 9.68342 11.6834 9.68342 11.2929 9.29289L8.70711 6.70711C8.31658 6.31658 8.31658 5.68342 8.70711 5.29289L11.2929 2.70711Z" fill="currentColor"/>
                                    <path d="M11.2929 14.7071C11.6834 14.3166 12.3166 14.3166 12.7071 14.7071L15.2929 17.2929C15.6834 17.6834 15.6834 18.3166 15.2929 18.7071L12.7071 21.2929C12.3166 21.6834 11.6834 21.6834 11.2929 21.2929L8.70711 18.7071C8.31658 18.3166 8.31658 17.6834 8.70711 17.2929L11.2929 14.7071Z" fill="currentColor" opacity="0.3"/>
                                </svg>
                            </span>
                        </span>
                    </div>
                    <div>
                        <div class="text-dark-75 font-weight-bolder font-size-h3 mb-0">
                            {{ $todayCancellations }}
                        </div>
                        <div class="text-muted font-weight-bold">Today's Cancelled</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    <span class="text-dark-75">Cancelled Transactions List</span>
                    <small class="text-muted d-block font-weight-bold">View and manage cancelled collection transactions</small>
                </h3>
            </div>
            <div class="card-toolbar">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <select wire:model="dateFilter" class="form-control form-control-sm">
                            <option value="">All Time</option>
                            <option value="today">Today</option>
                            <option value="week">This Week</option>
                            <option value="month">This Month</option>
                            <option value="year">This Year</option>
                        </select>
                    </div>
                    <div class="dropdown dropdown-inline">
                        <button type="button" class="btn btn-light-primary btn-icon btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ki ki-bold-more-ver"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="#" wire:click="exportExcel">
                                <i class="fas fa-file-excel text-success"></i> Export to Excel
                            </a>
                            <a class="dropdown-item" href="#" wire:click="exportPdf">
                                <i class="fas fa-file-pdf text-danger"></i> Export to PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
  
        <div class="card-body pt-5">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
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
                    <div wire:loading.remove class="col-md-12">
                        @if ($cancelledTransactions->isNotEmpty())
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-left min-w-150px" style="cursor: pointer;" wire:click="sortBy('customer')">
                                            Customer Name
                                            @if($sortField === 'customer')
                                                @if($sortDirection === 'asc') ↑ @else ↓ @endif
                                            @endif
                                        </th>
                                        <th class="text-left min-w-125px">Cancelled By</th>
                                        <th class="text-right min-w-100px" style="cursor: pointer;" wire:click="sortBy('amount')">
                                            Amount
                                            @if($sortField === 'amount')
                                                @if($sortDirection === 'asc') ↑ @else ↓ @endif
                                            @endif
                                        </th>
                                        <th class="text-center min-w-100px">Due Date</th>
                                        <th class="text-center min-w-100px" style="cursor: pointer;" wire:click="sortBy('cancelled_at')">
                                            Cancelled Date
                                            @if($sortField === 'cancelled_at')
                                                @if($sortDirection === 'asc') ↑ @else ↓ @endif
                                            @endif
                                        </th>
                                        <th class="text-left min-w-100px">Reason</th>
                                        <th class="text-center min-w-80px"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cancelledTransactions as $index => $collectionTransaction)
                                        <tr class="odd gradeX">
                                            <td class="text-left pl-0">
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-40 symbol-light-success mr-4">
                                                        <span class="symbol-label">
                                                            <span class="svg-icon svg-icon-lg svg-icon-success">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <polygon points="0,0 24,0 24,24 0,24"/>
                                                                        <path d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                        <path d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z" fill="#000000" fill-rule="nonzero"/>
                                                                    </g>
                                                                </svg>
                                                            </span>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <a href="{{ route('collections.collectionTransactions', $collectionTransaction->collection->customer_id) }}" 
                                                           target="_blank" 
                                                           class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">
                                                            {{ $collectionTransaction->collection->customer->name }}
                                                        </a>
                                                        <div class="text-muted font-weight-bold font-size-sm">
                                                            ID: #{{ $collectionTransaction->id }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-left pr-0">
                                                @if($collectionTransaction->cancelTransaction)
                                                    <div class="d-flex flex-column">
                                                        <span class="text-dark-75 font-weight-bolder font-size-lg mb-1">
                                                            {{ $collectionTransaction->cancelTransaction->user->name }}
                                                        </span>
                                                        <span class="text-muted font-weight-bold font-size-sm">
                                                            {{ $collectionTransaction->cancelTransaction->user->email ?? 'N/A' }}
                                                        </span>
                                                    </div>
                                                @else
                                                    <span class="text-muted font-italic">N/A</span>
                                                @endif
                                            </td>
                                            <td class="text-right pr-0">
                                                <span class="text-dark-75 font-weight-bolder font-size-lg">
                                                    @money($collectionTransaction->amount, 'PHP')
                                                </span>
                                            </td>
                                            <td class="text-center pr-0">
                                                <div class="d-flex flex-column">
                                                    <span class="text-dark-75 font-weight-bold font-size-lg mb-1">
                                                        {{ date('M j, Y', strtotime($collectionTransaction->due_date_at)) }}
                                                    </span>
                                                    <span class="text-muted font-weight-bold font-size-sm">
                                                        {{ date('g:i A', strtotime($collectionTransaction->due_date_at)) }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="text-center pr-0">
                                                <div class="d-flex flex-column">
                                                    @if($collectionTransaction->cancelled_at)
                                                        <span class="text-dark-75 font-weight-bold font-size-lg mb-1">
                                                            {{ date('M j, Y', strtotime($collectionTransaction->cancelled_at)) }}
                                                        </span>
                                                        <span class="text-muted font-weight-bold font-size-sm">
                                                            {{ date('g:i A', strtotime($collectionTransaction->cancelled_at)) }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted font-italic">Not specified</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="text-left pr-0">
                                                <div class="d-flex flex-column">
                                                    @if($collectionTransaction->remarks)
                                                        <span class="text-dark-75 font-weight-bold font-size-sm">
                                                            {{ Str::limit($collectionTransaction->remarks, 50) }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted font-italic">No reason specified</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="text-center pr-0">
                                                <div class="d-flex justify-content-center">
                                                    <a href="{{ route('collections.getCancelledTransactionDetails', $collectionTransaction->id) }}" class="btn btn-icon btn-light btn-hover-primary btn-sm" 
                                                            title="View Details" 
                                                            data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-md svg-icon-primary">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                    <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                                </g>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if(method_exists($cancelledTransactions, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $cancelledTransactions->links() }}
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
                                        <div class="text-muted mt-3">
                                            <p>Try adjusting your search criteria or clearing the search to view all cancelled transactions.</p>
                                        </div>
                                    @else
                                        <span class="text-lg text-dark mt-5">No cancelled transactions found.</span>
                                        <div class="text-muted mt-3">
                                            <p>There are currently no cancelled collection transactions to display.</p>
                                        </div>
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