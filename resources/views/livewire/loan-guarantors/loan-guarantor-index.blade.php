<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Guarantors
            </h3>
        </div>

        <div class="card-toolbar">
            <button class="btn btn-sm btn-primary"
                wire:click="$emit('openModal', 'loan-guarantors.loan-guarantor-form', {{ json_encode(['loanId' => $loanId]) }})">
                <i class="icon-md la la-plus"></i> Add Guarantor
            </button>
        </div>
    </div>

    <div class="card-body">
        @if ($loanGuarantors->isNotEmpty())
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <!--begin: Datatable-->
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Contact No.</th>
                                    <th>Address</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($loanGuarantors as $loanGuarantor)
                                    <tr>
                                        <td>
                                            {{ $loanGuarantor->name }}
                                        </td>
                                        <td>
                                            {{ $loanGuarantor->email }}
                                        </td>
                                        <td>
                                            {{ $loanGuarantor->contact_no }}
                                        </td>
                                        <td>
                                            {{ $loanGuarantor->address }}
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
                                                            <a wire:click="$emit('openModal', 'loan-guarantors.loan-guarantor-form', {{ json_encode(['loanId' => $loanId, 'loanGuarantorId' => $loanGuarantor->id]) }})"
                                                                class="navi-link cursor-pointer"
                                                                title="Edit collateral">
                                                                <span class="navi-icon mr-1"><i
                                                                        class="la la-pencil"></i></span>
                                                                <span class="navi-text">Edit</span>
                                                            </a>
                                                        </li>

                                                        <li class="navi-item">
                                                            <a wire:click="$emit('openModal', 'loan-guarantors.loan-guarantor-details', {{ json_encode(['loanId' => $loanId, 'loanGuarantorId' => $loanGuarantor->id]) }})"
                                                                class="navi-link cursor-pointer"
                                                                title="Edit collateral">
                                                                <span class="navi-icon mr-1"><i
                                                                        class="la la-eye"></i></span>
                                                                <span class="navi-text">View Details</span>
                                                            </a>
                                                        </li>

                                                        <li class="navi-item">
                                                            <a wire:click="confirmDeleteLoanGuarantor({{ $loanGuarantor->id }})"
                                                                title="Remove Guarantor"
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

                        @if (method_exists($loanGuarantors, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $loanGuarantors->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <h1 class="text-center">
                @if ($search)
                    No Guarantor Found
                @else
                    There are currently no guarantors.
                @endif
            </h1>
        @endif
    </div>
</div>
