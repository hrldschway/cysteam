@extends('layouts.admin')

@section('title', 'Show Petty Cash')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('pettyCashes.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Petty Cash Details</span>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Petty Cash Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        @if (!$pettyCash->is_submitted && $pettyCash->pettyCashDisbursements->isEmpty())
                            <form class="d-inline" action="{{ route('pettyCashes.destroy', $pettyCash->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger font-weight-bolder m-2 btn-delete-petty-cash"
                                    type="submit">
                                    <i class="icon-xl la la-trash"></i>
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('pettyCashes.submit', $pettyCash->id) }}" class="btn btn-primary btn-submit-petty-cash">
                            <i class="icon-xl la la-send" text-success mr-5></i> Submit
                        </a>
                    </div>
                </div>
    
                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Employee</span>
                                            </td>
                                            <td>
                                                @if ($pettyCash->employee)
                                                    <a href="{{ route('employees.show', $pettyCash->employee->id) }}">
                                                        {{ $pettyCash->employee->full_name }}
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Petty Cash Amount</span>
                                            </td>
                                            <td>
                                                @money($pettyCash->amount ?? 0, 'PHP')
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Remaining Petty Cash Amount to Replenish</span>
                                            </td>
                                            <td>
                                                @money($pettyCash->payable_disbursement_amount ?? 0, 'PHP')
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Remaining Petty Cash Amount</span>
                                            </td>
                                            <td>
                                                @money($pettyCash->remaining_amount ?? 0, 'PHP')
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Total Disbursement Amount</span>
                                            </td>
                                            <td>
                                                @money($pettyCash->total_disbursement_amount ?? 0, 'PHP')
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Purpose</span>
                                            </td>
                                            <td>
                                                {{ $pettyCash->purpose }}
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
    @livewire('petty-cashes.disbursements.index', ['pettyCashId' => $pettyCash->id])
@endsection
