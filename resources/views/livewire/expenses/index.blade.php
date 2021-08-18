<div>
    <div class="d-flex justify-content-end">
        <a class="btn btn-primary m-2 float-right" href="
        {{ route('reports.exportExpenses', 
            ['filter' => $filter, 'start' => $startDate, 'end' => $endDate, 'sortBy' => $sortBy]) }}
            ">
            <i class="icon-xl la la-download"></i> Export
        </a>
    </div>
    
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
            @if(auth()->user()->isSuperAdmin() || auth()->user()->isManager() || auth()->user()->isAdmin())
            <div class="card-toolbar">
                <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                    <i class="icon-xl la la-plus"></i>Create Expense
                </a>
            </div>
            @endif
        </div>
    
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Expenses
                </h3>
            </div>
            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="sortBy" name="sort" id="sort" class="form-control searchable-select">
                            <option value="all">All</option>
                            <option value="desc">Newest</option>
                            <option value="asc">Oldest</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit"><i class="la la-filter"></i></span>
                        </div>
                    </div>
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
                                                @if($expense->user && (method_exists($expense->user, 'thumbnails') && $expense->user->thumbnails()->isNotEmpty()))
                                                    <img src="{{ $expense->user->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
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
                                                {{ Carbon\Carbon::parse($expense->expense_at)->format('F j, Y') }}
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
                                                            <a href="{{ route('expenses.edit', $expense->id) }}" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                <span class="navi-text">Edit Expense</span>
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
        $('#sort').on('change', function (e) {
            @this.set('sortBy', e.target.value);
        });
    </script>
@endpush