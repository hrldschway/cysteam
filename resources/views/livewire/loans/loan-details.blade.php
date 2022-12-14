<div>
    <div class="row">
        <div class="col-12">
            @if (!$loanApplication || $loanApplication->is_rejected)
                <a wire:click="submitLoanApplication" class="btn btn-primary mb-2 float-right">
                    <i class="icon-xl flaticon-list"></i>
                    Submit Loan Application
                </a>
            @endif
        </div>
        <div class="col-12">
            <!--begin::Card-->
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title w-100 d-flex justify-content-between">
                        <h3 class="card-label">
                            Loan Details
                        </h3>
                        <div class="dropdown dropdown-inline">
                            <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                <i class="ki ki-bold-more-ver"></i>
                            </a>
                
                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                <ul class="navi navi-hover">
                                    <li class="navi-item">
                                        <a href="{{ route('loans.printNonNegotiablePromisoryNote') }}" target="_blank"
                                            class="navi-link cursor-pointer" title="Print non-negotiable promissory note">
                                            <span class="navi-icon mr-1"><i class="la la-print"></i></span>
                                            <span class="navi-text">Print Non-negotiable Promissory Note</span>
                                        </a>
                                    </li>
                                    <li class="navi-item">
                                        <a href="{{ route('loans.printCashReceipt') }}" target="_blank"
                                            class="navi-link cursor-pointer" title="Print cash receipt">
                                            <span class="navi-icon mr-1"><i class="la la-print"></i></span>
                                            <span class="navi-text">Print Cash Receipt</span>
                                        </a>
                                    </li>
                                    <li class="navi-item">
                                        <button wire:click="editLoan"
                                            class="navi-link cursor-pointer" title="Edit loan">
                                            <span class="navi-icon mr-1"><i class="la la-pencil"></i></span>
                                            <span class="navi-text">Edit</span>
                                        </button>
                                    </li>
                                    <li class="navi-item">
                                        <button wire:click="confirmDeleteLoan"
                                            class="navi-link cursor-pointer" title="Delete loan">
                                            <span class="navi-icon mr-1"><i class="la la-trash"></i></span>
                                            <span class="navi-text">Delete</span>
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="card-toolbar">
                        <a href="{{ route('loans.printNonNegotiablePromisoryNote') }}" class="btn btn-primary font-weight-bolder mr-2" target="_blank">
                            <i class="icon-xl la la-print"></i> Non-negotiable Promisory Note
                        </a>

                        <a href="{{ route('loans.printCashReceipt') }}" class="btn btn-primary font-weight-bolder mr-2" target="_blank">
                            <i class="icon-xl la la-print"></i> Cash Receipt
                        </a>

                        <button class="btn btn-primary font-weight-bolder mr-2" wire:click="editLoan">
                            <i class="icon-xl la la-pencil"></i>
                        </button>

                        <button class="btn btn-danger font-weight-bolder" wire:click="confirmDeleteLoan">
                            <i class="icon-xl la la-trash"></i>
                        </button>
                    </div> --}}
                </div>

                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <!--begin: Datatable-->
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">
                                                    Borrower
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('borrowers.show', $loan->borrower_id) }}">
                                                    {{ $loan->borrower->name }}
                                                </a>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">
                                                    Amount
                                                </span>
                                            </td>
                                            <td>
                                                @money($loan->amount ?? 0, 'PHP')
                                            </td>
                                        </tr>

                                    </tbody>

                                </table>
                                <!--end: Datatable-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Card-->
        </div>
    </div>
</div>
