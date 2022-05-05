<div>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Cash Advance Details
                        </h3>
                    </div>
                </div>

                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Employee </span>
                                            </td>

                                            <td>
                                                <a href="{{ route('employees.show', $cashAdvance->employee_id) }}">
                                                    {{ $cashAdvance->employee->full_name }}
                                                </a>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Amount </span>
                                            </td>

                                            <td>
                                                @money($cashAdvance->amount ?? 0, 'PHP')
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Balance </span>
                                            </td>

                                            <td>
                                                @money($cashAdvance->balance_amount ?? 0, 'PHP')
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('livewire.cash-advances.cash_advance_transactions')
</div>
