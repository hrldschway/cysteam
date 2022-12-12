<div>
    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                   Loan Guarantor Details
                </h3>
            </div>
        </div>

        <div class="card-body p-5">
            <div class="bg-white mb-5">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <!--begin: Datatable-->
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <tbody>
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Name</span>
                                        </td>
                                        <td>
                                            {{ $loanGuarantor->name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Address</span>
                                        </td>
                                        <td>
                                            {{ $loanGuarantor->street . ', ' . $loanGuarantor->city . ', ' . $loanGuarantor->province }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Contact No.</span>
                                        </td>
                                        <td>
                                            {{ $loanGuarantor->contact_no }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Email</span>
                                        </td>
                                        <td>
                                            {{ $loanGuarantor->email }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Relationship</span>
                                        </td>
                                        <td>
                                            {{ $loanGuarantor->relationship }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Guarantor Employer</span>
                                        </td>
                                        <td>
                                            {{ $loanGuarantor->guarantor_employer }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Guarantor Employer No.</span>
                                        </td>
                                        <td>
                                            {{ $loanGuarantor->guarantor_employer_number }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Form of Guarantee</span>
                                        </td>
                                        <td>
                                            {{ $loanGuarantor->form_of_guarantee }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <!--end: Datatable-->
                        </div>
                    </div>
                </div>
                <div class="bg-white-50 flex justify-end">
                    <span class="flex w-full rounded-md mt-0 w-auto">
                        <button wire:click="$emit('closeModal')" type="button"
                            class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Close
                        </button>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
