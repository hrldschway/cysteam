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
            <a href="{{ route('expenses.create') }}" class="btn btn-primary font-weight-bolder">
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
                <div class="input-group mr-2">
                    <select wire:model="expenseCategory" name="expenseCategory" id="expenseCategory" class="form-control searchable-select">
                        <option value="all">All</option>
                        @foreach($expenseCategories as $expenseCategory)
                            <option value="{{ $expenseCategory->name }}">{{ $expenseCategory->name }}</option>
                        @endforeach
                    </select>
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit"><i class="la la-filter"></i></span>
                    </div>
                </div>
            </div>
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
                                <th>Employee</th>
                                <th>Particulars</th>
                                <th>Expense Category</th>
                                <th>Vendor</th>
                                <th>Date Expense</th>
                                <th>Amount</th>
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
                                            {{ $expense->particulars }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @if ($expense->chartOfAccount)
                                                <a href="{{ route('chartOfAccounts.show', $expense->chartOfAccount->id) }}">
                                                    {{ $expense->chartOfAccount->name }}
                                                </a>
                                            @elseif ($expense->expense_category)
                                                {{ $expense->expense_category }}
                                            @else
                                                No expense category attached!
                                            @endif
                                        </span>
                                    </td>
                                    
                                    <td>
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @if ($expense->vendor)
                                                <a href="{{ route('vendors.show', $expense->vendor->id) }}">
                                                    {{ $expense->vendor->name }}
                                                </a>
                                            @elseif ($expense->payee)
                                                {{ $expense->payee }}
                                            @else
                                                No vendor attached!
                                            @endif
                                        </span>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ Carbon\Carbon::parse($expense->date_expense)->format('F j, Y') }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @money($expense->amount ?? 0, 'PHP')
                                        </span>
                                    </td>

                                    <td class="text-right">
                                        <div class="d-inline-flex">
                                            <a href="{{ route('expenses.show', $expense->id) }}" class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
                                            {{-- <a href="{{ route('expenses.edit', $expense->id) }}" class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-edit"></i>
                                            </a> --}}
                                            <button wire:click="confirm({{ $expense->id }})" class="btn btn-sm btn-clean btn-icon" type="submit">
                                                <i class="la la-trash"></i>
                                            </button>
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

@push('scripts')
    <script>
        $('#expenseCategory').on('change', function (e) {
            @this.set('expenseCategory', e.target.value);
        });
        $('#sort').on('change', function (e) {
            @this.set('sortBy', e.target.value);
        });
    </script>
    <script>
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
@endpush