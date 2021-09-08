@extends('layouts.admin')

@section('title', 'Show Petty Cash')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('pettyCashes.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Petty Cash Details</a>
    </li>
@endsection

@section('content')
    <div class="card-toolbar d-flex justify-content-end w-100 mb-3">
        @if (!$pettyCash->is_submitted && $pettyCash->amount > 0)
            <a href="{{ route('pettyCashes.submit', $pettyCash->id) }}" class="btn btn-primary btn-submit-petty-cash">
                <i class="icon-xl la la-send" text-success mr-5></i> Submit
            </a>
        @elseif ($pettyCash->is_submitted && $pettyCash->amount > 0)
            <button class="btn btn-light" disabled>Submitted</button>
        @endif
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Petty Cash Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        @if (!$pettyCash->is_submitted)
                            <a href="{{ route('pettyCashes.edit', $pettyCash->id) }}" class="btn btn-primary font-weight-bolder m-2">
                                <i class="icon-xl la la-pencil" text-success mr-5></i>
                            </a>
                        @endif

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
                                                        {{ $pettyCash->payable_transaction_balance }}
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
                                                <span class="text-muted">Disbursement Amount</span>
                                            </td>
                                            <td>
                                                @money($pettyCash->disbursement_amount ?? 0, 'PHP')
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

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Remarks</span>
                                            </td>
                                            <td>
                                                {{ $pettyCash->remarks }}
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

    @livewire('petty-cashes.show', ['pettyCashId' => $pettyCash->id])

@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-submit-petty-cash').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to edit and delete this after it's submitted.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        location.href = $('.btn-submit-petty-cash').attr('href');
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function(e) {
            $('.btn-delete-petty-cash').on('click', function(e) {
                var form =  $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Petty Cash!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
