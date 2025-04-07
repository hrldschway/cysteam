<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            
        </div>
        @if ($inProgress->count())
            <div class="card-toolbar">
                <span class="text-warning">
                    You have adjustment in-progress
                </span>
            </div>
        @else
            <div class="card-toolbar">
                <a href="{{ route('adjustmentRequests.create', $adjustment->id) }}" class="btn btn-primary btn-sm">
                    <i class="flaticon-add icon-md"></i>Add Adjustment Request
                </a>
            </div>
        @endif
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    @if ($adjustmentRequests->isNotEmpty())
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th class="text-nowrap">Document Type</th>
                                    <th>Amount</th>
                                    <th>Created At</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($adjustmentRequests as $adjustmentRequest)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">{{ strToUpper(substr($adjustmentRequest->document_type, 0, 3)) }}</div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $adjustmentRequest->document_type }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($adjustmentRequest->amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2 text-nowrap">
                                                        {{ Carbon\Carbon::parse($adjustmentRequest->created_at)->format('F j, Y') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    @if ($adjustmentRequest->is_done == 0)
                                                        <span class="font-weight-bolder label label-sm label-light-danger label-inline p-2 min-w-45px text-nowrap mb-3">
                                                            In-progress
                                                        </span>
                                                    @else
                                                        <span class="font-weight-bolder label label-sm label-light-success label-inline p-2 min-w-45px text-nowrap mb-3">
                                                            Completed
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <div class="d-flex align-items-center">
                                                <a href="{{ route('adjustmentRequests.show', [$adjustment->id, $adjustmentRequest->id]) }}" class="btn btn-sm btn-clean btn-icon" title="Adjustment Request Details">
                                                    <i class="la la-eye"></i>
                                                </a>
                                                @if($adjustmentRequest->receipt)
                                                    <a href="{{ route('adjustmentRequests.receipt', [$adjustment->id, $adjustmentRequest->id]) }}" class="btn btn-sm btn-clean btn-icon" title="View Receipt">
                                                        <i class="fas fa-receipt"></i>
                                                    </a>
                                                @endif
                                                @if (!$adjustmentRequest->is_done)
                                                    <form class="d-inline" action="{{ route('adjustmentRequests.destroy', [$adjustment->id, $adjustmentRequest->id]) }}" method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-clean btn-icon"
                                                            type="submit">
                                                            <i class="la la-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $adjustmentRequests->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>