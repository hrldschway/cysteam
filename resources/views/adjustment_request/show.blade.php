@extends('layouts.admin')

@section('title', 'Show Adjustment Request')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('customers.show', $adjustment->partner->id) }}" class="text-primary">Customer</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('adjustments.show', $adjustment->id) }}" class="text-primary">Adjustment Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Adjustment Request Details</a>
    </li>
@endsection

@section('content')
<div class="row d-flex justify-content-end">
    @if ($adjustmentRequest->is_done != 1 && $adjustmentRequest->adjustmentRequestItems->count())
        <form action="{{ route('adjustmentRequests.completeAdjustmentRequest', [$adjustment->id, $adjustmentRequest->id]) }}" method="POST">
            @csrf
            @method('PUT')
            <button class="btn btn-success m-2 mr-5 float-right btn-submit" type="submit">
                <i class="icon-md la la-check"></i>Mark as Completed
            </button>
        </form>
    @endif
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Adjustment Request Details
                    </h3>
                </div>
                @if ($adjustmentRequest->is_done != 1)
                    <div class="card-toolbar">
                        <form class="d-inline" action="{{ route('adjustmentRequests.destroy', [$adjustment->id, $adjustmentRequest->id]) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger font-weight-bolder m-2" type="submit">
                                <i class="icon-xl la la-trash"></i>
                            </button>
                        </form>
                    </div>
                @endif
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
                                            <span class="text-muted">Document Type</span>
                                        </td>
                                        <td>
                                            {{ $adjustmentRequest->document_type }}
                                        </td>
                                    </tr>
    
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Amount</span>
                                        </td>
                                        <td>
                                            @money($adjustmentRequest->adjustmentRequestItems->sum('amount_difference') ?? 0, 'PHP')
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Created At</span>
                                        </td>
                                        <td>
                                            {{ Carbon\Carbon::parse($adjustmentRequest->created_at)->format('F j, Y') }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Status</span>
                                        </td>
                                        <td>
                                            @if ($adjustmentRequest->is_done == 0)
                                                In-progress
                                            @else
                                                Completed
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

    <div class="col-md-12">
        @include('adjustment_request.adjustment_request_item')
    </div>
</div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-submit').on('click', function(e) {
                var form =  $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Complete Adjustment!",
                    text: "You won't be able to revert this!",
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