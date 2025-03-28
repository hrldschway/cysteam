<div>
    <div class="card card-custom gutter-b">
        <div class="card-header border-0 py-5">
            <div class="card-title">
                <h3 class="card-label">
                    <i class="fas fa-exchange-alt text-primary mr-2"></i>
                    Financial Transactions
                    <span class="d-block text-muted pt-2 font-size-sm">Transaction history and details</span>
                </h3>
            </div>
            <div class="card-toolbar">
                <div class="dropdown dropdown-inline mr-2">
                    <button type="button" class="btn btn-light-primary font-weight-bolder dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                        <i class="la la-download"></i> Export
                    </button>
                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                        <ul class="navi flex-column navi-hover py-2">
                            <li class="navi-header font-weight-bolder text-uppercase font-size-sm text-primary pb-2">
                                Export Options:
                            </li>
                            <li class="navi-item">
                                <a href="#" class="navi-link">
                                    <span class="navi-icon"><i class="la la-file-excel-o"></i></span>
                                    <span class="navi-text">Excel</span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="#" class="navi-link">
                                    <span class="navi-icon"><i class="la la-file-pdf-o"></i></span>
                                    <span class="navi-text">PDF</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <button type="button" class="btn btn-primary font-weight-bolder" data-toggle="modal" data-target="#newTransactionModal">
                    <i class="fas fa-plus"></i> New Transaction
                </button>
            </div>
        </div>
  
        <div class="card-body pt-0">
            <!-- Search and Filter tools -->
            <div class="mb-7">
                <div class="row align-items-center">
                    <div class="col-lg-9 col-xl-8">
                        <div class="row align-items-center">
                            <div class="col-md-4 my-2 my-md-0">
                                <div class="input-icon">
                                    <input type="text" class="form-control" placeholder="Search..." wire:model.debounce.300ms="search">
                                    <span><i class="flaticon2-search-1 text-muted"></i></span>
                                </div>
                            </div>
                            <div class="col-md-4 my-2 my-md-0">
                                <div class="d-flex align-items-center">
                                    <label class="mr-3 mb-0 d-none d-md-block">Type:</label>
                                    <select class="form-control" wire:model="typeFilter">
                                        <option value="">All</option>
                                        <option value="deposit">Deposits</option>
                                        <option value="withdrawal">Withdrawals</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 my-2 my-md-0">
                                <div class="d-flex align-items-center">
                                    <label class="mr-3 mb-0 d-none d-md-block">Date:</label>
                                    <select class="form-control" wire:model="dateFilter">
                                        <option value="">All Time</option>
                                        <option value="today">Today</option>
                                        <option value="week">This Week</option>
                                        <option value="month">This Month</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Transaction Summary Cards -->
            <div class="row mb-8">
                <div class="col-lg-4">
                    <div class="card card-custom bg-light-success card-stretch gutter-b">
                        <div class="card-body">
                            <span class="svg-icon svg-icon-success svg-icon-2x">
                                <i class="fas fa-arrow-down fa-2x text-success"></i>
                            </span>
                            <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">
                                @money($transactions->where('type', 'deposit')->sum('amount') ?? 0, 'PHP')
                            </span>
                            <span class="font-weight-bold text-muted font-size-sm">Total Deposits</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card card-custom bg-light-danger card-stretch gutter-b">
                        <div class="card-body">
                            <span class="svg-icon svg-icon-danger svg-icon-2x">
                                <i class="fas fa-arrow-up fa-2x text-danger"></i>
                            </span>
                            <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">
                                @money($transactions->where('type', 'withdrawal')->sum('amount') ?? 0, 'PHP')
                            </span>
                            <span class="font-weight-bold text-muted font-size-sm">Total Withdrawals</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card card-custom bg-light-primary card-stretch gutter-b">
                        <div class="card-body">
                            <span class="svg-icon svg-icon-primary svg-icon-2x">
                                <i class="fas fa-chart-line fa-2x text-primary"></i>
                            </span>
                            <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">
                                {{ $transactions->count() }}
                            </span>
                            <span class="font-weight-bold text-muted font-size-sm">Total Transactions</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div wire:loading wire:target="search, typeFilter, dateFilter" class="col-md-12 mt-8">
                        <div class="w-100 d-flex justify-content-center align-items-center">
                            <div class="spinner spinner-primary spinner-lg mr-3"></div>
                            <span class="font-weight-bold text-muted font-size-lg">Loading transactions...</span>
                        </div>
                    </div>
                    <div wire:loading.remove wire:target="search, typeFilter, dateFilter" class="col-md-12">
                        @if ($transactions->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-hover table-vertical-center">
                                    <thead>
                                        <tr class="text-left">
                                            <th class="pl-0" style="width: 40px">ID</th>
                                            <th style="min-width: 150px">User</th>
                                            <th style="min-width: 120px">Type</th>
                                            <th style="min-width: 120px" class="text-right">Amount</th>
                                            <th style="min-width: 180px">Description</th>
                                            <th style="min-width: 130px">Date</th>
                                            <th style="min-width: 80px" class="text-right pr-5">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($transactions as $transaction)
                                            <tr>
                                                <td class="pl-0">
                                                    <span class="text-dark-75 font-weight-bolder">#{{ $transaction->id }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="symbol symbol-40 symbol-light-primary mr-3">
                                                            <span class="symbol-label font-size-h5">
                                                                {{ substr($transaction->user->name, 0, 1) }}
                                                            </span>
                                                        </div>
                                                        <a href="{{ route('users.show', $transaction->user_id) }}" class="text-dark-75 font-weight-bold text-hover-primary">
                                                            {{ $transaction->user->name }}
                                                        </a>
                                                    </div>
                                                </td>
                                                <td>
                                                    @if(strtolower($transaction->type) == 'deposit')
                                                        <span class="label label-lg label-light-success label-inline font-weight-bold py-4">
                                                            <i class="fas fa-arrow-down mr-1"></i> Deposit
                                                        </span>
                                                    @elseif(strtolower($transaction->type) == 'withdrawal')
                                                        <span class="label label-lg label-light-danger label-inline font-weight-bold py-4">
                                                            <i class="fas fa-arrow-up mr-1"></i> Withdrawal
                                                        </span>
                                                    @else
                                                        <span class="label label-lg label-light-info label-inline font-weight-bold py-4">
                                                            {{ ucwords($transaction->type) }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="text-right">
                                                    @if(strtolower($transaction->type) == 'deposit')
                                                        <span class="font-weight-bolder font-size-lg text-success">+@money($transaction->amount, 'PHP')</span>
                                                    @elseif(strtolower($transaction->type) == 'withdrawal')
                                                        <span class="font-weight-bolder font-size-lg text-danger">-@money($transaction->amount, 'PHP')</span>
                                                    @else
                                                        <span class="font-weight-bolder font-size-lg">@money($transaction->amount, 'PHP')</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="text-dark-75">{{ $transaction->description }}</div>
                                                </td>
                                                <td>
                                                    <div class="text-dark-75 font-weight-bolder">
                                                        {{ $transaction->created_at->format('M d, Y') }}
                                                        <div class="text-muted font-weight-bold">{{ $transaction->created_at->format('h:i A') }}</div>
                                                    </div>
                                                </td>
                                                <td class="text-right pr-0">
                                                    <div class="dropdown dropdown-inline">
                                                        <a href="javascript:;" class="btn btn-sm btn-clean btn-icon" data-toggle="dropdown">
                                                            <i class="ki ki-bold-more-hor"></i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                                                            <ul class="navi navi-hover py-2">
                                                                <li class="navi-item">
                                                                    <a href="#" class="navi-link">
                                                                        <span class="navi-icon"><i class="fas fa-eye"></i></span>
                                                                        <span class="navi-text">View Details</span>
                                                                    </a>
                                                                </li>
                                                                <li class="navi-item">
                                                                    <a href="#" class="navi-link">
                                                                        <span class="navi-icon"><i class="fas fa-file-invoice"></i></span>
                                                                        <span class="navi-text">Print Receipt</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if(method_exists($transactions, 'links'))
                                <div class="d-flex justify-content-center mt-5">
                                    {{ $transactions->links() }}
                                </div>
                            @endif
                        @else
                            <div class="card card-custom bg-light-warning">
                                <div class="card-body p-10">
                                    <div class="text-center">
                                        <span class="svg-icon svg-icon-warning svg-icon-6x mb-5">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"/>
                                                    <path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z" fill="#000000" opacity="0.3" transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) "/>
                                                    <path d="M11.5,9 C10.3954305,9 9.5,9.8954305 9.5,11 C9.5,12.1045695 10.3954305,13 11.5,13 C12.6045695,13 13.5,12.1045695 13.5,11 C13.5,9.8954305 12.6045695,9 11.5,9 Z" fill="#000000"/>
                                                </g>
                                            </svg>
                                        </span>
                                        <div class="font-weight-bold font-size-h4 mb-3">No Transactions Found</div>
                                        <p class="text-dark-75 font-size-lg">There are currently no transactions for this loan fund.</p>
                                        <button type="button" class="btn btn-primary mt-3" data-toggle="modal" data-target="#newTransactionModal">
                                            <i class="fas fa-plus"></i> Add First Transaction
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal for new transaction (for demonstration, you would need to implement the actual form) -->
    <div class="modal fade" id="newTransactionModal" tabindex="-1" role="dialog" aria-labelledby="newTransactionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="newTransactionModalLabel">New Transaction</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label>Transaction Type</label>
                            <select class="form-control">
                                <option value="deposit">Deposit</option>
                                <option value="withdrawal">Withdrawal</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Amount</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">PHP</span>
                                </div>
                                <input type="text" class="form-control" placeholder="Enter amount">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea class="form-control" rows="3" placeholder="Enter transaction details"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary font-weight-bold">Submit Transaction</button>
                </div>
            </div>
        </div>
    </div>
</div>
