<div>
    <div class="row">
        <div class="col-12">
            <!--begin::Card-->
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Manual Journal Details
                        </h3>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <!--begin: Datatable-->
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Memo</span>
                                            </td>
                                            <td>
                                                {{ $manualJournal->memo }}
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Is Adjusting Journal Entry</span>
                                            </td>
                                            <td>
                                                @if($manualJournal->is_adjusting_journal_entry)
                                                    <i class="la la-check text-success"></i>
                                                @else
                                                    <i class="la la-close text-danger"></i>
                                                @endif
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Journal Date</span>
                                            </td>
                                            <td>
                                                {{ date('F j, Y', strtotime($manualJournal->journal_date)) }}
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
