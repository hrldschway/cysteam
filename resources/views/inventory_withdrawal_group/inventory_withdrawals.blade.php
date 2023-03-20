<div class="card card-custom mb-10 row">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Inventory Withdrawal
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('inventoryWithdrawalGroups.attachInventoryWithdrawalForm', $inventoryWithdrawalGroup->id) }}" class="btn btn-primary">
                <i class="icon-xl la la-plus" text-success mr-5></i>Attach Inventory Withdrawal
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Description</th>
                                    <th>Total Cost</th>
                                    <th>Total Sales</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($inventoryWithdrawals as $inventoryWithdrawal)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $inventoryWithdrawal->employee->first_name . ' ' . $inventoryWithdrawal->employee->last_name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $inventoryWithdrawal->description }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($inventoryWithdrawal->total_amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($inventoryWithdrawal->total_sales ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    @if($inventoryWithdrawal->date)
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ Carbon\Carbon::parse($inventoryWithdrawal->date)->format('F j, Y') }}
                                                    </span>
                                                    @endIf
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="text-right">
                                                <div class="d-inline-flex">
                                                    <a href="{{ route('inventoryWithdrawals.show', $inventoryWithdrawal->id) }}"
                                                            class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip">
                                                            <i class="la la-eye"></i>
                                                    </a>
                                                    
                                                        <form method="POST" class="d-inline" action="{{ route('inventoryWithdrawalGroups.detachInventoryWithdrawal', [$inventoryWithdrawalGroup->id, $inventoryWithdrawal->id]) }}">
                                                                @csrf

                                                                <input name="_method" type="hidden" value="DELETE">
                                                                <button type="submit" class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title='Delete'><i class="la la-trash"></i></button>
                                                        </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $inventoryWithdrawals->links() }}
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>