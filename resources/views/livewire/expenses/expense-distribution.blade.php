<div class="card card-custom mb-10 row">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Expense Distributions
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('expenseDistributions.create', $expense->id) }}"
                class="ml-3 btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i>Add Expense Distribution
            </a>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="w-100">
            <form action="" method="GET">
                <div class="form-group">
                    <div class="input-group">
                        <input wire:model="search" type="text" class="form-control" name="search"
                        value="{{ request()->get('search') }}" placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($expenseDistributions->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th width="40%">Expense Category</th>
                                    <th class="text-center">Particulars</th>
                                    <th class="text-center">Amount</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($expenseDistributions as $expenseDistribution)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <a href="{{ route('chartOfAccounts.show', $expenseDistribution->chartOfAccount->id) }}">
                                                        {{ $expenseDistribution->chartOfAccount->name }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                {{ $expenseDistribution->particulars }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="text-center">
                                                @money($expenseDistribution->amount ?? 0, 'PHP')
                                            </div>
                                        </td>
                                        
                                        <td class="text-right">
                                            <form class="d-inline" action="{{ route('expenseDistributions.destroy', [$expense->id, $expenseDistribution->id]) }}"
                                                method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $expenseDistributions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
