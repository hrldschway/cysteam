@extends('layouts.admin')

@section('title', 'Show Petty Cash Disbursement')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('pettyCashes.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('pettyCashes.show', $pettyCash->id) }}" class="text-muted">Petty Cash Details</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Petty Cash Disbursement Details</span>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Petty Cash Disbursement Details
                        </h3>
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
                                                <span class="text-muted">Supplier</span>
                                            </td>
                                            <td>
                                                @if ($pettyCashDisbursement->supplier)
                                                    <a href="{{ route('suppliers.show', $pettyCashDisbursement->supplier->id) }}">
                                                        {{ $pettyCashDisbursement->supplier->name }}
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Account Title</span>
                                            </td>
                                            <td>
                                                {{ $pettyCashDisbursement->accountTitle->name }}
                                            </td>
                                        </tr>
                                        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Amount</span>
                                            </td>
                                            <td>
                                                @money($pettyCashDisbursement->amount ?? 0, 'PHP')
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Purpose</span>
                                            </td>
                                            <td>
                                                {{ $pettyCashDisbursement->particulars }}
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Reference</span>
                                            </td>
                                            <td>
                                                {{ $pettyCashDisbursement->reference }}
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Series Id</span>
                                            </td>
                                            <td>
                                                @if ($pettyCashDisbursement->series_id)
                                                    {{ $pettyCashDisbursement->series_id }}
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Date Created</span>
                                            </td>
                                            <td>
                                                {{ Carbon\Carbon::parse($pettyCashDisbursement->created_at)->format('F j, Y') }}
                                            </td>
                                        </tr>
                                        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Is Liquidated</span>
                                            </td>
                                            <td>
                                                @if ($pettyCashDisbursement->is_liquidated)
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                @endif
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
@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-petty-cash-disbursement').on('click', function(e) {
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
