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
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Template Name</span>
                                            </td>
                                            <td>
                                                {{ $manualJournal->template_name ?? '' }}
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Type</span>
                                            </td>
                                            <td>
                                                {{ $manualJournal->type ?? '' }}
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Days in advance</span>
                                            </td>
                                            <td>
                                                {{ $manualJournal->days_in_advance ?? '' }}
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Interval</span>
                                            </td>
                                            <td>
                                                {{ $manualJournal->interval ?? '' }}
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Recurring Type</span>
                                            </td>
                                            <td>
                                                {{ $manualJournal->recurring_type ?? '' }}
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Recurring Day</span>
                                            </td>
                                            <td>
                                                {{ $manualJournal->recurring_day ?? '' }}
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Recurring Month</span>
                                            </td>
                                            <td>
                                                {{ $manualJournal->recurring_month ?? '' }}
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Start Date</span>
                                            </td>
                                            <td>
                                                @if($manualJournal->start_date)
                                                    {{ date('F j, Y', strtotime($manualJournal->start_date)) }}
                                                @endif
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">End Date</span>
                                            </td>
                                            <td>
                                                @if($manualJournal->end_date)
                                                    {{ date('F j, Y', strtotime($manualJournal->end_date)) ?? '' }}
                                                @endif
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
