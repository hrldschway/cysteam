<div>
    <div class="row">
        <div class="col-12">
            <!--begin::Card-->
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Payable Voucher Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="{{ route('payableVouchers.printPayableVoucher', $payableVoucher->id) }}" class="btn btn-sm btn-primary" target="_blank">
                            <i class="la la-print"></i>
                            Print
                        </a>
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
                                                <span class="text-muted">Partner</span>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-col line-height-md">
                                                    <a href="{{ route(strtolower(class_basename($payableVoucher->partner_type)) . 's.show', $payableVoucher->partner_id) }}" class="font-weight-bold">
                                                        {{ $payableVoucher->partner_name }}
                                                    </a>
                                                    <span class="text-muted text-sm font-weight-bold">
                                                        {{ class_basename($payableVoucher->partner_type) }}
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Bank Name</span>
                                            </td>
                                            <td>
                                                {{ $payableVoucher->bank_name }}
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Check Number</span>
                                            </td>
                                            <td>
                                                {{ $payableVoucher->check_number ?? '' }}
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Date</span>
                                            </td>
                                            <td>
                                                {{ date('F j, Y', strtotime($payableVoucher->date)) }}
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Reference</span>
                                            </td>
                                            <td>
                                                {{ $payableVoucher->reference }}
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Particulars</span>
                                            </td>
                                            <td>
                                                {{ $payableVoucher->particulars }}
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Total Debit</span>
                                            </td>
                                            <td>
                                                @money($payableVoucher->total_debit, 'PHP')
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Total Credit</span>
                                            </td>
                                            <td>
                                                @money($payableVoucher->total_credit, 'PHP')
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Remarks</span>
                                            </td>
                                            <td>
                                                {{ $payableVoucher->remarks ?? '' }}
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Prepared By</span>
                                            </td>
                                            <td>
                                                @if($payableVoucher->prepared_by)
                                                    @php
                                                        $user = App\Models\User::find($payableVoucher->prepared_by);
                                                    @endphp
                                                    <a href="{{ route('users.show', $user->id) }}">
                                                        {{ $user->name ?? '' }}
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Reviewed By</span>
                                            </td>
                                            <td>
                                                @if($payableVoucher->reviewed_by)
                                                    @php
                                                        $user = App\Models\User::find($payableVoucher->reviewed_by);
                                                    @endphp
                                                    <a href="{{ route('users.show', $user->id) }}">
                                                        {{ $user->name ?? '' }}
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Approved By</span>
                                            </td>
                                            <td>
                                                @if($payableVoucher->approved_by)
                                                    @php
                                                        $user = App\Models\User::find($payableVoucher->approved_by);
                                                    @endphp
                                                    <a href="{{ route('users.show', $user->id) }}">
                                                        {{ $user->name ?? '' }}
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Created By</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('users.show', $payableVoucher->user_id) }}">
                                                    {{ $payableVoucher->user->name ?? '' }}
                                                </a>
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
