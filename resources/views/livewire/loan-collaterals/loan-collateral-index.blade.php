<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Collaterals
            </h3>
        </div>
        <div class="card-toolbar">
            <button class="btn btn-primary"
                wire:click="$emit('openModal', 'loan-collaterals.loan-collateral-form', {{ json_encode(['loanId' => $loanId]) }})">
                <i class="icon-xl la la-plus"></i> Add Collateral
            </button>
        </div>
    </div>

    <div class="card-body">
        @if ($collaterals->isNotEmpty())
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <!--begin: Datatable-->
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Collateral Type</th>
                                    <th>Value</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($collaterals as $collateral)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        @if ($collateral->is_others)
                                                            {{ $collateral->collateral_type }} -
                                                            ({{ $collateral->product_name }})
                                                        @else
                                                            {{ $collateral->collateral_type }}
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        @money($collateral->value ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-right">
                                            <div class="dropdown dropdown-inline">
                                                <a href="#"
                                                    class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>

                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                                    style="">
                                                    <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            <a href="{{ route('loans.collateral', [$loanId, $collateral->id]) }}"
                                                                data-toggle="tooltip" title="View Collateral"
                                                                class="navi-link">
                                                                <span class="navi-icon"><i class="la la-eye"></i></span>
                                                                <span class="navi-text">View Collateral Details</span>
                                                            </a>
                                                        </li>

                                                        <li class="navi-item">
                                                            <a class="navi-link cursor-pointer" title="Edit Collateral"
                                                                data-toggle="tooltip"
                                                                wire:click="$emit('openModal', 'loan-collaterals.loan-collateral-form', {{ json_encode(['loanId' => $loanId, 'collateralId' => $collateral->id]) }})">
                                                                <span class="navi-icon mr-1">
                                                                    <i class="la la-pencil"></i>
                                                                </span>
                                                                <span class="navi-text">
                                                                    Edit
                                                                </span>
                                                            </a>
                                                        </li>

                                                        <li class="navi-item">
                                                            <a wire:click="confirmDeleteCollateral({{ $collateral->id }})"
                                                                data-toggle="tooltip" title="Delete collateral"
                                                                class="navi-link cursor-pointer">
                                                                <span class="navi-icon mr-1">
                                                                    <i class="la la-trash"></i>
                                                                </span>
                                                                <span class="navi-text">
                                                                    Delete
                                                                </span>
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

                        @if (method_exists($collaterals, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $collaterals->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <h1 class="text-center">
                @if ($search || $collateralsPage > 1)
                    No Collateral Found
                @else
                    There are currently no collaterals
                @endif
            </h1>
        @endif
    </div>
</div>
